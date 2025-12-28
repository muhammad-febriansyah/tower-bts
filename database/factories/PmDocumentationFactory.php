<?php

namespace Database\Factories;

use App\Models\AsetLumpsum;
use App\Models\PmDocumentation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PmDocumentationFactory extends Factory
{
    protected $model = PmDocumentation::class;

    public function definition(): array
    {
        $tipe = ['foto', 'video', 'document'];
        $selectedTipe = fake()->randomElement($tipe);

        $extensions = [
            'foto' => ['jpg', 'jpeg', 'png'],
            'video' => ['mp4', 'mov', 'avi'],
            'document' => ['pdf', 'doc', 'docx'],
        ];

        $extension = fake()->randomElement($extensions[$selectedTipe]);
        $fileName = 'pm_doc_' . fake()->dateTime()->format('Ymd_His') . '.' . $extension;

        return [
            'aset_lumpsum_id' => AsetLumpsum::inRandomOrder()->first()?->id,
            'tipe' => $selectedTipe,
            'file_path' => 'pm_documentations/' . $fileName,
            'file_name' => $fileName,
            'keterangan' => fake()->sentence(10),
            'latitude' => fake()->latitude(-10, 5),
            'longitude' => fake()->longitude(95, 141),
            'uploaded_by' => User::engineers()->inRandomOrder()->first()?->id,
        ];
    }

    public function foto(): static
    {
        return $this->state(function (array $attributes) {
            $extension = fake()->randomElement(['jpg', 'jpeg', 'png']);
            $fileName = 'pm_foto_' . fake()->dateTime()->format('Ymd_His') . '.' . $extension;
            return [
                'tipe' => 'foto',
                'file_path' => 'pm_documentations/foto/' . $fileName,
                'file_name' => $fileName,
            ];
        });
    }

    public function video(): static
    {
        return $this->state(function (array $attributes) {
            $extension = fake()->randomElement(['mp4', 'mov']);
            $fileName = 'pm_video_' . fake()->dateTime()->format('Ymd_His') . '.' . $extension;
            return [
                'tipe' => 'video',
                'file_path' => 'pm_documentations/video/' . $fileName,
                'file_name' => $fileName,
            ];
        });
    }

    public function document(): static
    {
        return $this->state(function (array $attributes) {
            $extension = fake()->randomElement(['pdf', 'doc', 'docx']);
            $fileName = 'pm_doc_' . fake()->dateTime()->format('Ymd_His') . '.' . $extension;
            return [
                'tipe' => 'document',
                'file_path' => 'pm_documentations/document/' . $fileName,
                'file_name' => $fileName,
            ];
        });
    }
}
