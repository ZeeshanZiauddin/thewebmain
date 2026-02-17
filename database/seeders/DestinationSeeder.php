<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\City;
use App\Models\Country;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class DestinationSeeder extends Seeder
{
    // public function run(): void
    // {
    //     $faker = \Faker\Factory::create();
    //     $faker->addProvider(new \DavidBadura\FakerMarkdownGenerator\FakerProvider($faker));

    //     $cities = City::all();
    //     $countries = Country::all();

    //     if ($cities->isEmpty() && $countries->isEmpty()) {
    //         $this->command->info('No cities or countries found. Seed some first.');
    //         return;
    //     }

    //     for ($i = 0; $i < 20; $i++) {

    //         $parent = Arr::random(array_merge($cities->all(), $countries->all()));

    //         $title = $faker->city();

    //         Destination::create([
    //             'title' => $title,
    //             'slug' => Str::slug($title), // 👈 ADD SLUG HERE
    //             'long_title' => $faker->sentence(6),
    //             'tags' => implode(',', $faker->words(rand(3, 5))), // 👈 TAGS ADDED HERE
    //             'images' => [
    //                 $faker->imageUrl(640, 480, 'travel', true),
    //                 $faker->imageUrl(640, 480, 'travel', true)
    //             ],
    //             'description' => $faker->markdown(),
    //             'excerpt' => $faker->paragraph(1),
    //             'faqs' => [
    //                 [
    //                     'question' => 'What is the best time to visit?',
    //                     'answer' => $faker->sentence(),
    //                 ],
    //                 [
    //                     'question' => 'Is a visa required?',
    //                     'answer' => $faker->boolean ? 'Yes' : 'No',
    //                 ],
    //                 [
    //                     'question' => 'What are the top attractions?',
    //                     'answer' => implode(', ', $faker->words(5)),
    //                 ]
    //             ],
    //             'destinationable_id' => $parent->id,
    //             'destinationable_type' => get_class($parent),
    //         ]);
    //     }
    // }
}