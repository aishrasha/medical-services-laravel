<?php
namespace App\Http\Controllers;

use App\Services\MedicalAiService;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class MedicalAssistantController extends Controller
{
    public function index()
    {
        return view('medical-assistant');
    }

    public function analyze(Request $request, MedicalAiService $medicalAi)
    {
        try {

            Log::info('Medical AI Request Started');

            $validated = $request->validate([
                'case_type' => ['required', 'in:lab_report,xray,prescription,discharge_summary,other'],
                'patient_note' => ['nullable', 'string', 'max:800'],
                'medical_file' => [
                    'required',
                    'file',
                    'max:15360',
                    'mimes:pdf,jpg,jpeg,png,webp',
                ],
            ]);

            Log::info('Validation Passed', [
                'case_type' => $validated['case_type'],
                'patient_note' => $validated['patient_note'] ?? null,
            ]);

            if ($request->hasFile('medical_file')) {

                $file = $request->file('medical_file');

                Log::info('File Uploaded', [
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'size' => $file->getSize(),
                ]);
            }

            $result = $medicalAi->analyze(
                $request->file('medical_file'),
                $validated['case_type'],
                $validated['patient_note'] ?? null
            );

            Log::info('AI Raw Result', [
                'result' => $result,
            ]);

            /*
            |--------------------------------------------------------------------------
            | Normalize Missing Keys
            |--------------------------------------------------------------------------
            */

            $result = [
                'case_type' => $result['case_type'] ?? 'Unknown',

                'recommended_department' =>
                    $result['recommended_department'] ?? 'General Medicine',

                'plain_summary' =>
                    $result['plain_summary'] ?? 'No summary available.',

                'patient_context' =>
                    $result['patient_context'] ?? '',

                'what_ai_can_see' =>
                    $result['what_ai_can_see'] ?? [],

                'key_findings' =>
                    $result['key_findings'] ?? [],

                'xray_review_points' =>
                    $result['xray_review_points'] ?? [],

                'measurements' =>
                    $result['measurements'] ?? [],

                'questions_for_specialist' =>
                    $result['questions_for_specialist'] ?? [],

                'next_steps' =>
                    $result['next_steps'] ?? [],

                'limitations' =>
                    $result['limitations'] ?? '',

                'disclaimer' =>
                    $result['disclaimer'] ?? '',

                'urgent_flags' =>
                    $result['urgent_flags'] ?? [],
            ];

            Log::info('Normalized Result Ready');

            return back()
                ->with('result', $result)
                ->with(
                    'uploadedFile',
                    $request->file('medical_file')->getClientOriginalName()
                );

        } catch (RequestException $exception) {

            Log::error('HTTP Request Exception', [
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTraceAsString(),
            ]);

            return back()
                ->withInput()
                ->withErrors([
                    'medical_file' =>
                        'The AI service could not read this file. Please try a clearer image or smaller PDF.'
                ]);

        } catch (RuntimeException $exception) {

            Log::error('Runtime Exception', [
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTraceAsString(),
            ]);

            return back()
                ->withInput()
                ->withErrors([
                    'medical_file' => $exception->getMessage()
                ]);

        } catch (Throwable $exception) {

            Log::error('Medical AI Fatal Error', [
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTraceAsString(),
            ]);

            return back()
                ->withInput()
                ->withErrors([
                    'medical_file' =>
                        'ERROR: ' . $exception->getMessage()
                ]);
        }
    }
}
