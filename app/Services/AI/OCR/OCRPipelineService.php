<?php

namespace App\Services\AI\OCR;

use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Illuminate\Support\Facades\Log;
use Exception;

class OCRPipelineService
{
    protected string $pythonPath;
    protected string $workerScriptPath;

    public function __construct()
    {
        // Allow configuring python path via env, default to 'python' on Windows
        $this->pythonPath = env('PYTHON_PATH', 'python');
        $this->workerScriptPath = base_path('python/ocr_worker/main.py');
    }

    /**
     * Dispatch OCR execution to the Python worker subprocess.
     *
     * @param string $filePath Absolute path to document
     * @param string $lang OCR language config ('ara+fra')
     * @return array Structured OCR payload
     */
    public function executeOCR(string $filePath, string $lang = 'ara+fra'): array
    {
        if (!file_exists($filePath)) {
            throw new Exception("Target document file not found at: {$filePath}");
        }

        if (!file_exists($this->workerScriptPath)) {
            throw new Exception("Python OCR script not found at: {$this->workerScriptPath}");
        }

        Log::channel('queue')->info("Launching Python OCR Subprocess for: {$filePath}");

        // Build process array safely (no exec string injection vectors)
        $process = new Process([
            $this->pythonPath,
            $this->workerScriptPath,
            '--file', $filePath,
            '--lang', $lang
        ]);

        $process->setTimeout(180); // OCR processing can take up to 3 minutes for large documents

        try {
            $process->mustRun();
            
            $output = $process->getOutput();
            $result = json_decode($output, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::channel('queue')->error("Python OCR returned malformed JSON: " . substr($output, 0, 1000));
                throw new Exception("Malformed JSON response from Python OCR Worker.");
            }

            return $result;

        } catch (ProcessFailedException $e) {
            $errorOutput = $process->getErrorOutput();
            Log::channel('queue')->error("Python OCR Process Crash: " . $errorOutput);
            throw new Exception("OCR sub-process failed execution: " . $e->getMessage() . " | Error: " . $errorOutput);
        } catch (Exception $e) {
            Log::channel('queue')->error("OCR Pipeline general failure: " . $e->getMessage());
            throw $e;
        }
    }
}
