<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('articulos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('marca', 50);
            $table->string('categoria', 100);
            $table->decimal('precio', 10, 2);
            $table->integer('stock')->default(0);
            $table->timestamps();
        });

        DB::table('articulos')->insert([
            ['nombre' => 'Cuaderno', 'marca' => 'Norma', 'categoria' => 'Cuadernos', 'precio' => 5.99, 'stock' => 100, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Lápiz', 'marca' => 'Faber-Castell', 'categoria' => 'Lápices', 'precio' => 0.99, 'stock' => 200, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Bolígrafo', 'marca' => 'Bic', 'categoria' => 'Bolígrafos', 'precio' => 1.49, 'stock' => 150, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Resaltador', 'marca' => 'Stabilo', 'categoria' => 'Resaltadores', 'precio' => 2.99, 'stock' => 80, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Carpeta', 'marca' => 'Esselte', 'categoria' => 'Carpetas', 'precio' => 3.49, 'stock' => 60, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Tip-Ex', 'marca' => 'Tipp-Ex', 'categoria' => 'Correctores', 'precio' => 3.49, 'stock' => 40, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articulos');
    }
};
