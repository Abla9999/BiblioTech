<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $titre
 * @property string $auteur
 * @property string|null $description
 * @property \Illuminate\Support\Carbon $date_publication
 * @property int $categorie_id
 * @property bool $disponible
 * @property string|null $isbn
 * @property int $quantite_total
 * @property int $quantite_disponible
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Categorie $categorie
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Reservation> $reservations
 * @property-read int|null $reservations_count
 * @method static \Database\Factories\LivreFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Livre newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Livre newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Livre query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Livre whereAuteur($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Livre whereCategorieId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Livre whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Livre whereDatePublication($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Livre whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Livre whereDisponible($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Livre whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Livre whereIsbn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Livre whereQuantiteDisponible($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Livre whereQuantiteTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Livre whereTitre($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Livre whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Livre extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre', 
        'auteur', 
        'description', 
        'date_publication', 
        'categorie_id',
        'disponible',
        'isbn',
        'quantite_total',
        'quantite_disponible'
    ];

    protected $casts = [
        'date_publication' => 'date',
        'disponible' => 'boolean',
    ];

    // Relation avec la catégorie
    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    // Relation avec les réservations
    public function reservations()
{
    return $this->hasMany(Reservation::class);
}

    // Vérifier si le livre est disponible
    public function estDisponible()
    {
        return $this->quantite_disponible > 0;
    }
}