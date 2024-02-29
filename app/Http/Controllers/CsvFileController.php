<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Chapter;
use App\Models\Diploma;
use App\Models\Subject;
use App\Models\AnswerQcm;
use App\Models\Qcm;
use Illuminate\Support\Facades\Storage;
use App\Models\FlashCard;

class CsvFileController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:admin');
    }

    public function importDataFromCSV(Request $request)
    {
        // Check if file is present in the request
        if ($request->hasFile('QcmFile')) {
            // Get the file
            $file = $request->file('QcmFile');

            // Move the file to a temporary location
            $filePath = $file->storeAs('temp', 'qcm_import.csv');

            // Open the CSV file for reading
            if (($handle = fopen(storage_path('app/' . $filePath), "r")) !== false) {
                // Skip the header row
                fgetcsv($handle, 1000, ",");

                // Loop through each row in the CSV file
                while (($data = fgetcsv($handle, 1000, ",")) !== false) {
                    // Fetch Chapter, Diploma, and Subject IDs
                    // $chapter = Chapter::where('name', $data[2])->first();
                    $diploma = Diploma::where('name', $data[9])->first();
                    //$subject = Subject::where('name', $data[10])->first();
                    // Create the Qcm record
                    $qcm = Qcm::create([
                        'question' => $data[0], // Adjust index according to your CSV columns
                        'position' => $data[1],
                        'chapter_id' => $data[2], //$chapter ? $chapter->id : null,
                        'score' => $data[3],
                        'time' => $data[4],
                        'category' => $data[5],
                        'level' => $data[6],
                        'title' => $data[7],
                        'descriptions' => $data[8],
                        'diploma_id' => $diploma ? $diploma->id : null,
                        'subject_id' => $data[10], //$subject ? $subject->id : null,
                        'pay' => $data[11],
                    ]);
                    // Create the Answer records
                    // Assuming $data is your CSV row data
                    $answerData1 = [
                        'qcm_id' => $qcm->id,
                        'answer' => isset($data[12]) ? $data[12] : null,
                        'correct' => isset($data[13]) ? $data[13] : null,
                        'position' => 1,
                    ];

                    $answerData2 = [
                        'qcm_id' => $qcm->id,
                        'answer' => isset($data[14]) ? $data[14] : null,
                        'correct' => isset($data[15]) ? $data[15] : null,
                        'position' => 2,
                    ];

                    $answerData3 = [
                        'qcm_id' => $qcm->id,
                        'answer' => isset($data[16]) ? $data[16] : null,
                        'correct' => isset($data[17]) ? $data[17] : null,
                        'position' => 3,
                    ];

                    $answerData4 = [
                        'qcm_id' => $qcm->id,
                        'answer' => isset($data[18]) ? $data[18] : null,
                        'correct' => isset($data[19]) ? $data[19] : null,
                        'position' => 4,
                    ];

                    $answer1 = AnswerQcm::create($answerData1);
                    $answer2 = AnswerQcm::create($answerData2);
                    $answer3 = AnswerQcm::create($answerData3);
                    $answer4 = AnswerQcm::create($answerData4);
                }
                fclose($handle);
            }

            // Delete the temporary file
            Storage::delete($filePath);

            return "Data imported successfully.";
        } else {
            return "No file uploaded.";
        }
    }
    public function importFlashCardsFromCSV(Request $request)
    {
        // Check if file is present in the request
        if ($request->hasFile('flashCardFile')) {
            // Get the file
            $file = $request->file('flashCardFile');

            // Move the file to a temporary location
            $filePath = $file->storeAs('temp', 'flash_card_import.csv');

            // Open the CSV file for reading
            if (($handle = fopen(storage_path('app/' . $filePath), "r")) !== false) {
                // Skip the header row
                fgetcsv($handle, 1000, ",");
                // Loop through each row in the CSV file
                while (($data = fgetcsv($handle, 1000, ",")) !== false) {

                    // Create FlashCard record
                    $flashCardData = [
                        'question' => $data[0],
                        'answer' => $data[1],
                        'correct' => $data[2],
                        'position' => $data[3],
                        'chapter_id' => $data[4] ?? null,
                        'title' => $data[5],
                        'descriptions' => $data[6],
                        'pay' => $data[7],
                        'status' => $data[8],
                        'score' => $data[9],
                        'time' => $data[10],
                        'category' => $data[11],
                        'level' => $data[12],
                        'diploma_id' => $data[13] ?? null,
                        'subject_id' => $data[14] ?? null,
                    ];
                    // Create FlashCard record
                    FlashCard::create($flashCardData);
                }

                // Close the file handle
                fclose($handle);
            }

            // Delete the temporary file
            unlink(storage_path('app/' . $filePath));

            return "FlashCards imported successfully.";
        } else {
            return "No file uploaded.";
        }
    }
}
