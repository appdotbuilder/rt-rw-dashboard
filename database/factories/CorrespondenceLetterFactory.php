<?php

namespace Database\Factories;

use App\Models\CorrespondenceLetter;
use App\Models\Resident;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CorrespondenceLetter>
 */
class CorrespondenceLetterFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\App\Models\CorrespondenceLetter>
     */
    protected $model = CorrespondenceLetter::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $letterType = $this->faker->randomElement(['domicile', 'event_permit', 'introduction']);
        $issueDate = $this->faker->dateTimeBetween('-6 months', 'now');
        
        return [
            'letter_type' => $letterType,
            'letter_number' => $this->generateLetterNumber($letterType, $issueDate),
            'resident_id' => Resident::factory(),
            'recipient' => $this->faker->optional()->company(),
            'purpose' => $this->getPurposeByType($letterType),
            'issue_date' => $issueDate,
            'valid_until' => $letterType === 'domicile' 
                ? $this->faker->dateTimeBetween($issueDate, '+6 months')
                : null,
            'additional_data' => $this->getAdditionalData($letterType),
            'status' => $this->faker->randomElement(['draft', 'issued']),
        ];
    }

    /**
     * Generate letter number based on type and date.
     */
    protected function generateLetterNumber(string $letterType, $issueDate): string
    {
        $prefix = match($letterType) {
            'domicile' => 'DOM',
            'event_permit' => 'EVT',
            'introduction' => 'INT',
            default => 'LET'
        };
        
        $year = date('Y', strtotime($issueDate));
        $month = date('m', strtotime($issueDate));
        $sequence = random_int(1, 999);
        
        return sprintf('%s/%s/%s/%03d', $prefix, $month, $year, $sequence);
    }

    /**
     * Get purpose based on letter type.
     */
    protected function getPurposeByType(string $letterType): string
    {
        return match($letterType) {
            'domicile' => $this->faker->randomElement([
                'Keperluan administrasi bank',
                'Persyaratan beasiswa',
                'Keperluan BPJS',
                'Administrasi pekerjaan'
            ]),
            'event_permit' => $this->faker->randomElement([
                'Pernikahan',
                'Acara keluarga',
                'Pengajian',
                'Arisan RT'
            ]),
            'introduction' => $this->faker->randomElement([
                'Pengurusan KTP',
                'Pendaftaran sekolah',
                'Administrasi kantor',
                'Keperluan pribadi'
            ]),
            default => $this->faker->sentence()
        };
    }

    /**
     * Get additional data based on letter type.
     */
    protected function getAdditionalData(string $letterType): ?array
    {
        return match($letterType) {
            'event_permit' => [
                'event_date' => $this->faker->dateTimeBetween('now', '+1 month')->format('Y-m-d'),
                'estimated_attendees' => random_int(20, 200),
                'location' => $this->faker->address()
            ],
            default => null
        };
    }

    /**
     * Indicate that the letter is issued.
     */
    public function issued(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'issued',
        ]);
    }
}