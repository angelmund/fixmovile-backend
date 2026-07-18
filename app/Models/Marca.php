<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Marca
 * 
 * @property int $id
 * @property string $nombre
 * @property string|null $logo
 * @property bool $activo
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class Marca extends Model
{
	protected $table = 'marcas';

	protected $casts = [
		'activo' => 'bool'
	];

	protected $fillable = [
		'nombre',
		'logo',
		'activo'
	];
}
