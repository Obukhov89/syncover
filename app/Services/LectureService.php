<?php

namespace App\Services;

use App\Models\Lecture;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\Element\Image;
use PhpOffice\PhpWord\Element\Table;
use PhpOffice\PhpWord\Element\Text;
use PhpOffice\PhpWord\Element\TextRun;
use PhpOffice\PhpWord\IOFactory;

class LectureService
{
    public function parseAndStructure(UploadedFile $file, $courseId): array
    {
        $path = $file->storeAs('temp', uniqid() . '.docx');
        $fullPath = storage_path('app/' . $path);
        $phpWord = IOFactory::load($fullPath);

        $result = [];
        $meta = [];
        $foundMeta = true;

        foreach ($phpWord->getSections() as $section) {
            foreach ($section->getElements() as $element) {
                $this->processElement($element, $result, $meta, $foundMeta);
            }
        }

        unlink($fullPath);

        return [
            'courseId' => $courseId,
            'meta' => $meta,
            'content' => $result,
        ];
    }

    private function processElement($element, array &$result, array &$meta = [], bool &$foundMeta = true)
    {

        $metaKeysMap = [
            'Время на изучение (часов)' => 'hours',
            'Дисциплина' => 'course_title',
            'Тема' => 'topic',
            'Тип занятия' => 'lesson_type',
        ];

        if ($element instanceof TextRun) {
            $text = '';
            $isCode = true;
            $hasText = false;
            $isBold = false;

            foreach ($element->getElements() as $child) {
                if ($child instanceof Text) {
                    $childText = $child->getText();
                    $text .= $childText;
                    $hasText = $hasText || trim($childText) !== '';

                    $fontStyle = $child->getFontStyle();
                    $fontName = $fontStyle ? strtolower($fontStyle->getName()) : '';

                    // Проверка на жирность
                    if ($fontStyle && $fontStyle->isBold()) {
                        $isBold = true;
                    }

                    if (!in_array($fontName, ['courier', 'courier new', 'consolas'])) {
                        $isCode = false;
                    }
                }
            }

            $text = trim($text);
            if ($text !== '') {
                if ($foundMeta && preg_match('/^([^:]+):\s*(.+)$/u', $text, $matches)) {
                    $key = trim($matches[1]);
                    $value = trim($matches[2]);

                    // Применяем маппинг
                    $meta[$metaKeysMap[$key] ?? $key] = $value;
                } else {
                    $foundMeta = false;
                    $result[] = [
                        'type' => $isBold ? 'header' : ($isCode ? 'code' : 'text'),
                        'content' => $text,
                    ];
                }
            }
            return;
        }

        if ($element instanceof Text) {
            $text = trim($element->getText());
            if ($text !== '') {
                if ($foundMeta && preg_match('/^([^:]+):\s*(.+)$/u', $text, $matches)) {
                    $key = trim($matches[1]);
                    $value = trim($matches[2]);
                    $meta[$metaKeysMap[$key] ?? $key] = $value;
                } else {
                    $foundMeta = false;
                    $result[] = ['type' => 'text', 'content' => $text];
                }
            }
            return;
        }

        if ($element instanceof Table) {
            $rows = $element->getRows();

            // Проверка: таблица 1x1 => возможный код
            if (count($rows) === 1 && count($rows[0]->getCells()) === 1) {
                $cell = $rows[0]->getCells()[0];
                $code = '';

                foreach ($cell->getElements() as $cellElement) {
                    if ($cellElement instanceof TextRun) {
                        foreach ($cellElement->getElements() as $t) {
                            if ($t instanceof Text) {
                                $code .= $t->getText() . "\n";
                            }
                        }
                    } elseif ($cellElement instanceof Text) {
                        $code .= $cellElement->getText() . "\n";
                    }
                }

                $code = trim($code);
                if ($code !== '') {
                    $foundMeta = false;
                    $result[] = ['type' => 'code', 'content' => $code];
                    return;
                }
            }

            // Обычная таблица
            $table = [];
            foreach ($rows as $row) {
                $rowData = [];
                foreach ($row->getCells() as $cell) {
                    $cellText = '';
                    foreach ($cell->getElements() as $cellElement) {
                        if ($cellElement instanceof TextRun) {
                            foreach ($cellElement->getElements() as $inner) {
                                if ($inner instanceof Text) {
                                    $cellText .= $inner->getText() . ' ';
                                }
                            }
                        } elseif ($cellElement instanceof Text) {
                            $cellText .= $cellElement->getText() . ' ';
                        }
                    }
                    $rowData[] = trim($cellText);
                }
                $table[] = $rowData;
            }

            if (!empty($table)) {
                $foundMeta = false;
                $result[] = ['type' => 'table', 'rows' => $table];
            }

            return;
        }

        if ($element instanceof Image) {
            $imageData = $element->getImageStringData(true);
            $ext = $element->getImageExtension();
            $fileName = uniqid('img_') . '.' . $ext;

            Storage::disk('public')->put("uploads/$fileName", $imageData);
            $foundMeta = false;
            $result[] = ['type' => 'image', 'src' => "/storage/uploads/$fileName"];
            return;
        }

        // Рекурсивная обработка вложенных элементов
        if (method_exists($element, 'getElements')) {
            foreach ($element->getElements() as $child) {
                $this->processElement($child, $result, $meta, $foundMeta);
            }
        }
    }

    public function saveLecture($courseId, $structuredData)
    {
        return Lecture::create([
            'course_id' => $courseId,
            'title' => $structuredData['meta']['topic'] ?? null,
            'discipline_name' => $structuredData['meta']['course_title'] ?? null,
            'number_hours' => isset($structuredData['meta']['hours']) ? (int)$structuredData['meta']['hours'] : null,
            'type_lecture' => $structuredData['meta']['lesson_type'] ?? null,
            'content' => json_encode($structuredData['content'], JSON_UNESCAPED_UNICODE),

        ]);
    }

    public function getLecturesWithCourse($courseId)
    {
        return Lecture::where('course_id', $courseId)->get();
    }

    public function lectureGetById($lectureId)
    {
        return Lecture::where('id', $lectureId)->first();
    }
}
