<?php
namespace Database\Factories;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
/** @extends Factory<\App\Models\Menu> */
class MenuFactory extends Factory {
    public function definition(): array {
        $name = fake()->words(3,true);
        return [
            'category_id'=>Category::factory(),'name'=>Str::title($name),
            'slug'=>Str::slug($name).'-'.fake()->unique()->numberBetween(1,999999),
            'description'=>fake()->sentence(),'price'=>fake()->numberBetween(15,120)*1000,
            'image'=>'images/menus/placeholder.jpg','status'=>'tersedia','badge'=>null,
            'is_featured'=>false,'sort_order'=>fake()->numberBetween(1,100),
        ];
    }
}
