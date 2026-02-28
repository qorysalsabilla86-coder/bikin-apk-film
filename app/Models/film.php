<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class film extends Model
{
protected $fillable =[

"title",
"description",
"image_path",
"genre_id"]
;
public function genre (): BelongsTo
{
    return $this->belongsTo(related:genre::class);
}
}
