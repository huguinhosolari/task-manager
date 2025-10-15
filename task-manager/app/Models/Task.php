<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model {
    protected $fillable = ['title', 'completed'];

    // Ejemplo de método de negocio (encapsulación)
    public function markAsCompleted() {
        $this->completed = true;
        $this->save();
    }
}
