<?php

namespace Database\Factories;

use App\Models\FinancialTransaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FinancialTransaction>
 */
class FinancialTransactionFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\App\Models\FinancialTransaction>
     */
    protected $model = FinancialTransaction::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = $this->faker->randomElement(['income', 'expense']);
        
        $incomeCategories = ['Iuran Bulanan', 'Donasi', 'Sewa Fasilitas', 'Kegiatan'];
        $expenseCategories = ['Kegiatan Sosial', 'Operasional', 'Pemeliharaan', 'Konsumsi', 'Listrik', 'Air'];
        
        return [
            'transaction_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'amount' => $this->faker->randomFloat(2, 10000, 5000000),
            'description' => $this->faker->sentence(),
            'type' => $type,
            'category' => $type === 'income' 
                ? $this->faker->randomElement($incomeCategories)
                : $this->faker->randomElement($expenseCategories),
            'reference_number' => $this->faker->optional()->numerify('REF-########'),
        ];
    }

    /**
     * Indicate that the transaction is income.
     */
    public function income(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'income',
            'category' => $this->faker->randomElement(['Iuran Bulanan', 'Donasi', 'Sewa Fasilitas', 'Kegiatan']),
        ]);
    }

    /**
     * Indicate that the transaction is expense.
     */
    public function expense(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'expense',
            'category' => $this->faker->randomElement(['Kegiatan Sosial', 'Operasional', 'Pemeliharaan', 'Konsumsi']),
        ]);
    }
}