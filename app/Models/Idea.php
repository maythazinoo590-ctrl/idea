<?php

namespace App\Models;

use App\Enums\IdeaStatus;
use App\Models\Step;
use App\Models\User;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class Idea extends Model
{
    /** @use HasFactory<\Database\Factories\IdeaFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'status',
        'image_path',
        'links',
    ];

    protected $casts = [
        'links' => AsArrayObject::class,
        'status' => IdeaStatus::class,



    ];
    protected $attributes = [
        'status' => IdeaStatus::PENDING->value,
    ];


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public static function StatusCounts(User $user): Collection
    {
        $counts = $user->ideas()
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $statusCounts = collect(IdeaStatus::cases())
            ->mapWithKeys(fn($status) => [
                $status->value => $counts->get($status->value, 0),
            ])
            ->put('all', $user->ideas()->count());

        return $statusCounts;
    }
    public function steps(): HasMany
    {
        return $this->hasMany(Step::class);
    }
}
