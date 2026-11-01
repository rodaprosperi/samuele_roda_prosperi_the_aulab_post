<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
     Schema::create('categories', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->timestamps();
    });

    $categories = ['Tecnologia', 'Sport', 'Politica', 'Economia', 'Cultura', 'Scienza'];

    foreach ($categories as $category) {
        \App\Models\Category::create(['name' => $category]);
    }
}
};
