<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class AudioProcessorService
{
    public function processAudio(string $filePath): array
    {
        try {
            $duration = 0;

            // Try using getID3 if available
            if (class_exists('\getID3')) {
                $getID3 = new \getID3;
                $fileInfo = $getID3->analyze($filePath);
                $duration = round($fileInfo['playtime_seconds'] ?? 0);
            }
            // Fallback to ffprobe if available
            elseif ($this->commandExists('ffprobe')) {
                $command = sprintf(
                    'ffprobe -v error -show_entries format=duration -of default=noprint_wrappers=1:nokey=1 %s 2>&1',
                    escapeshellarg($filePath)
                );
                $output = shell_exec($command);
                $duration = round(floatval(trim($output)));
            }
            // Last resort: estimate from file size (very rough)
            else {
                $fileSize = filesize($filePath);
                // Rough estimate: 128kbps average bitrate
                $duration = round($fileSize / (128 * 1024 / 8));
            }

            return [
                'duration' => max(0, $duration),
            ];
        } catch (\Exception $e) {
            Log::error('AudioProcessor error: '.$e->getMessage());

            return [
                'duration' => 180, // Default 3 minutes
            ];
        }
    }

    protected function commandExists(string $command): bool
    {
        $return = shell_exec(sprintf('where %s 2>nul', escapeshellarg($command)));

        return ! empty($return);
    }

    public function generateKeyframesFromBeats(string $filePath): array
    {
        $keyframes = [];

        for ($i = 0; $i < 10; $i++) {
            $keyframes[] = [
                'timestamp' => $i * 5000,
                'type' => 'led',
                'data' => [
                    'red' => rand(0, 255),
                    'green' => rand(0, 255),
                    'blue' => rand(0, 255),
                ],
            ];
        }

        return $keyframes;
    }
}
