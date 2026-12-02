<?php

namespace App\Services;

use App\Models\BugReport;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class BugReportNormalizationClient
{
    /**
     * Create a new client instance.
     */
    public function __construct(
        protected ?string $url,
        protected ?string $key,
        protected string $model = 'gpt-4o-mini',
        protected int $timeout = 30,
        protected int $maxInputChars = 4000,
        protected int $maxOutputChars = 1200,
    ) {
        //
    }

    /**
     * Check whether the normalization service is configured.
     */
    public function configured(): bool
    {
        return filled($this->url) && filled($this->key);
    }

    /**
     * Get the normalization service configuration.
     *
     * @return array<string, mixed>
     */
    public function config(): array
    {
        return [
            'url' => $this->url,
            'model' => $this->model,
            'timeout' => $this->timeout,
            'max_input_chars' => $this->maxInputChars,
            'max_output_chars' => $this->maxOutputChars,
        ];
    }

    /**
     * Normalize a bug report into a canonical text for duplicate detection.
     *
     * @throws RuntimeException
     */
    public function normalize(BugReport $report): string
    {
        if (! $this->configured()) {
            throw new RuntimeException('Layanan normalisasi belum dikonfigurasi.');
        }

        $response = Http::timeout($this->timeout)
            ->retry(2, 300)
            ->withToken((string) $this->key)
            ->post((string) $this->url, [
                'model' => $this->model,
                'temperature' => 0.1,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Anda menormalkan laporan bug untuk deteksi duplikat. Ringkas dan samakan bahasa tanpa menambah fakta.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $this->promptFor($report),
                    ],
                ],
            ]);

        $response->throw();

        $text = $response->json('choices.0.message.content');

        if (! is_string($text) || trim($text) === '') {
            throw new RuntimeException('Layanan normalisasi tidak mengembalikan teks.');
        }

        return Str::limit(trim($text), $this->maxOutputChars, '');
    }

    /**
     * Resolve a client from configuration.
     */
    public static function fromConfig(): self
    {
        $config = config('services.normalization', []);

        return new self(
            url: $config['url'] ?? null,
            key: $config['key'] ?? null,
            model: $config['model'] ?? 'gpt-4o-mini',
            timeout: (int) ($config['timeout'] ?? 30),
            maxInputChars: (int) ($config['max_input_chars'] ?? 4000),
            maxOutputChars: (int) ($config['max_output_chars'] ?? 1200),
        );
    }

    /**
     * Build the normalization prompt from report fields.
     */
    private function promptFor(BugReport $report): string
    {
        $description = Str::limit((string) $report->description, $this->maxInputChars);

        $lines = [
            "Judul: {$report->title}",
            'Modul: '.($report->module ?? '-'),
            "Deskripsi: {$description}",
        ];

        foreach ([
            'Langkah reproduksi' => $report->steps_to_reproduce,
            'Hasil diharapkan' => $report->expected_result,
            'Hasil aktual' => $report->actual_result,
        ] as $label => $value) {
            if (filled($value)) {
                $lines[] = $label.': '.Str::limit((string) $value, 800);
            }
        }

        $input = implode("\n", $lines);

        return <<<PROMPT
        Normalisasi laporan bug berikut menjadi teks kanonik untuk deteksi duplikat.
        Tulis 2-5 kalimat padat yang mencakup: gejala utama, lokasi/modul, pesan error atau kode, kondisi/langkah pemicu, dan dampak.
        Gunakan bahasa yang konsisten (Indonesia). Pertahankan istilah teknis, kode error, dan nama fitur apa adanya.
        Jangan menambah fakta, dugaan penyebab, atau solusi. Jika informasi tidak ada, lewati.

        {$input}
        PROMPT;
    }
}
