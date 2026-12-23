<?php

namespace App\Models;

use App\Concerns\HasUserStamps;
use Database\Factories\QualificationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Qualification extends Model
{
    /** @use HasFactory<QualificationFactory> */
    use HasFactory;

    use HasUserStamps;

    protected function casts()
    {
        return [
            'graduation_date' => 'immutable_datetime',
        ];
    }

    /**
     * @return BelongsTo<Speciality, $this>
     */
    public function major(): BelongsTo
    {
        return $this->belongsTo(Speciality::class, 'major_id');
    }

    /**
     * @return BelongsTo<Speciality, $this>
     */
    public function minor(): BelongsTo
    {
        return $this->belongsTo(Speciality::class, 'minor_id');
    }

    /**
     * @return BelongsTo<EducationalSublevel, $this>
     */
    public function educationalSublevel(): BelongsTo
    {
        return $this->belongsTo(EducationalSublevel::class, 'educational_sublevel_id');
    }

    /**
     * @return BelongsTo<IncludedSpecialization, $this>
     */
    public function includedSpecialty(): BelongsTo
    {
        return $this->belongsTo(IncludedSpecialization::class, 'included_specialty_id');
    }

    /**
     * @return BelongsTo<ScientificDegree, $this>
     */
    public function scientificDegree(): BelongsTo
    {
        return $this->belongsTo(ScientificDegree::class, 'scientific_degree_id');
    }

    /**
     * @return BelongsTo<ScientificDegree, $this>
     */
    public function graduationCountry(): BelongsTo
    {
        return $this->belongsTo(ScientificDegree::class, 'graduation_country_id');
    }

    /**
     * @return BelongsTo<QualificationGrade, $this>
     */
    public function rating(): BelongsTo
    {
        return $this->belongsTo(QualificationGrade::class, 'rating_id');
    }

    /**
     * @return BelongsTo<GpaType, $this>
     */
    public function gpaType(): BelongsTo
    {
        return $this->belongsTo(GpaType::class, 'gpa_type_id');
    }

    /**
     * @return BelongsTo<StudyType, $this>
     */
    public function studyType(): BelongsTo
    {
        return $this->belongsTo(StudyType::class, 'study_type_id');
    }
}
