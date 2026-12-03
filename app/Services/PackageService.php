<?php

namespace App\Services;

/**
 * Sumber kebenaran tunggal untuk paket undangan.
 *
 * Semua logika fitur & batas paket harus lewat service ini agar tidak
 * tersebar di controller, model, maupun view.
 */
class PackageService
{
    /**
     * Seluruh definisi paket dari config.
     *
     * @return array<string, array<string, mixed>>
     */
    public function all(): array
    {
        return config('packages.options', []);
    }

    /**
     * Daftar key paket yang valid.
     *
     * @return array<int, string>
     */
    public function keys(): array
    {
        return array_keys($this->all());
    }

    /**
     * Paket default yang dipakai saat data tidak valid.
     */
    public function default(): string
    {
        $default = (string) config('packages.default', 'pro');

        if ($this->isValid($default)) {
            return $default;
        }

        $first = array_key_first($this->all());

        return $first !== null ? $first : 'pro';
    }

    public function isValid(?string $paket): bool
    {
        return is_string($paket) && array_key_exists($paket, $this->all());
    }

    /**
     * Ubah paket apa pun menjadi key yang valid.
     */
    public function normalize(?string $paket): string
    {
        return $this->isValid($paket) ? $paket : $this->default();
    }

    /**
     * Definisi lengkap satu paket.
     *
     * @return array<string, mixed>
     */
    public function get(?string $paket): array
    {
        return $this->all()[$this->normalize($paket)] ?? [];
    }

    public function label(?string $paket): string
    {
        return (string) ($this->get($paket)['label'] ?? ucfirst((string) $paket));
    }

    public function description(?string $paket): string
    {
        return (string) ($this->get($paket)['description'] ?? '');
    }

    /**
     * @return array<string, bool>
     */
    public function features(?string $paket): array
    {
        return $this->get($paket)['features'] ?? [];
    }

    public function hasFeature(?string $paket, string $feature): bool
    {
        return (bool) ($this->features($paket)[$feature] ?? false);
    }

    /**
     * @return array<string, int|null>
     */
    public function limits(?string $paket): array
    {
        return $this->get($paket)['limits'] ?? [];
    }

    /**
     * Batas pemakaian sebuah fitur. `null` berarti tanpa batas.
     */
    public function limit(?string $paket, string $key): ?int
    {
        $limits = $this->limits($paket);

        // Fail-closed: key yang tidak didefinisikan tidak boleh dianggap tanpa batas.
        if (! array_key_exists($key, $limits)) {
            return 0;
        }

        $value = $limits[$key];

        return $value === null ? null : (int) $value;
    }

    /**
     * Sisa kuota pemakaian fitur. `null` berarti tanpa batas.
     */
    public function remaining(?string $paket, string $key, int $used): ?int
    {
        $limit = $this->limit($paket, $key);

        return $limit === null ? null : max(0, $limit - $used);
    }

    public function reached(?string $paket, string $key, int $used): bool
    {
        $limit = $this->limit($paket, $key);

        return $limit !== null && $used >= $limit;
    }

    /**
     * @return array<string, string>
     */
    public function featureLabels(): array
    {
        return config('packages.feature_labels', []);
    }

    /**
     * @return array<string, string>
     */
    public function limitLabels(): array
    {
        return config('packages.limit_labels', []);
    }

    /**
     * Label fitur yang aktif pada satu paket.
     *
     * @return array<int, string>
     */
    public function enabledFeatureLabels(?string $paket): array
    {
        $labels = $this->featureLabels();

        return collect($this->features($paket))
            ->filter(fn ($enabled) => (bool) $enabled)
            ->keys()
            ->map(fn ($key) => $labels[$key] ?? ucfirst(str_replace('_', ' ', $key)))
            ->values()
            ->all();
    }

    /**
     * Ringkasan batas pemakaian untuk ditampilkan di UI.
     *
     * @return array<int, array{key: string, label: string, limit: int|null, unlimited: bool}>
     */
    public function limitSummary(?string $paket): array
    {
        $labels = $this->limitLabels();

        return collect($this->limits($paket))
            ->map(fn ($limit, $key) => [
                'key' => $key,
                'label' => $labels[$key] ?? ucfirst(str_replace('_', ' ', $key)),
                'limit' => $limit === null ? null : (int) $limit,
                'unlimited' => $limit === null,
            ])
            ->values()
            ->all();
    }

    /**
     * Data siap pakai untuk satu paket (label, fitur, batas, ringkasan).
     *
     * @return array<string, mixed>
     */
    public function option(?string $paket): array
    {
        $key = $this->normalize($paket);

        return $this->buildOption($key);
    }

    /**
     * Data siap pakai untuk komponen pilihan paket.
     *
     * @return array<int, array<string, mixed>>
     */
    public function options(): array
    {
        return collect(array_keys($this->all()))
            ->map(fn (string $key) => $this->buildOption($key))
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function buildOption(string $key): array
    {
        $package = $this->all()[$key] ?? [];

        return [
            'value' => $key,
            'label' => $package['label'] ?? ucfirst($key),
            'description' => $package['description'] ?? '',
            'features' => $package['features'] ?? [],
            'limits' => $package['limits'] ?? [],
            'feature_labels' => $this->enabledFeatureLabels($key),
            'limit_summary' => $this->limitSummary($key),
        ];
    }
}
