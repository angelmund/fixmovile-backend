<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class EstadosReparacione
 * 
 * @property int $id
 * @property string $nombre
 * @property string $color
 * @property string|null $icono
 * @property bool $activo
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class EstadosReparacion extends Model
{
	protected $table = 'estados_reparaciones';

	protected $casts = [
		'activo' => 'bool'
	];

	protected $fillable = [
		'nombre',
		'color',
		'icono',
		'activo'
	];
}
