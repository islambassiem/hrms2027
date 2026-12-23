<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read mixed|null $name
 * @method static \Database\Factories\CategoryFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category query()
 */
	class Category extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read mixed|null $name
 * @method static \Database\Factories\CountryFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country query()
 */
	class Country extends \Eloquent {}
}

namespace App\Models{
/**
 * @property \App\Enums\FamilyRelationshipEnum $relationship
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read \App\Models\Employee|null $employee
 * @property-read mixed|null $name
 * @method static \Database\Factories\DependentFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dependent newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dependent newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dependent query()
 */
	class Dependent extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read mixed|null $name
 * @method static \Database\Factories\DesignationFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Designation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Designation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Designation query()
 */
	class Designation extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read mixed|null $name
 * @method static \Database\Factories\EducationalSublevelFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalSublevel newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalSublevel newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalSublevel query()
 */
	class EducationalSublevel extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Organization> $activeOrganization
 * @property-read int|null $active_organization_count
 * @property-read \App\Models\Category|null $category
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\OrganizationalUnit|null $department
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Designation> $designation
 * @property-read int|null $designation_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Designation> $designations
 * @property-read int|null $designations_count
 * @property-read \App\Models\User|null $editor
 * @property-read \App\Models\Gender|null $gender
 * @property-read \App\Models\MaritalStatus|null $maritalStatus
 * @property-read mixed|null $name
 * @property-read \App\Models\Country|null $nationality
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Organization> $organizations
 * @property-read int|null $organizations_count
 * @property-read \App\Models\Religion|null $religion
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\EmployeeFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee query()
 */
	class Employee extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name_en
 * @property string $name_ar
 * @property string|null $code
 * @property int $sort_order
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Carbon\CarbonImmutable|null $created_at
 * @property \Carbon\CarbonImmutable|null $updated_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read mixed|null $name
 * @method static \Database\Factories\GenderFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gender newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gender newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gender query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gender whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gender whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gender whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gender whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gender whereNameAr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gender whereNameEn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gender whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gender whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Gender whereUpdatedBy($value)
 */
	class Gender extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read mixed|null $name
 * @method static \Database\Factories\GpaTypeFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GpaType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GpaType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GpaType query()
 */
	class GpaType extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read mixed|null $name
 * @method static \Database\Factories\IncludedSpecializationFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IncludedSpecialization newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IncludedSpecialization newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IncludedSpecialization query()
 */
	class IncludedSpecialization extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read mixed|null $name
 * @method static \Database\Factories\MaritalStatusFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus query()
 */
	class MaritalStatus extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read mixed|null $name
 * @method static \Database\Factories\OrganizationFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Organization newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Organization newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Organization query()
 */
	class Organization extends \Eloquent {}
}

namespace App\Models{
/**
 * @property \App\Enums\OrganizationalUnitTypeEnum $type
 * @property-read \Illuminate\Database\Eloquent\Collection<int, OrganizationalUnit> $children
 * @property-read int|null $children_count
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read mixed|null $name
 * @property-read OrganizationalUnit|null $parent
 * @method static \Database\Factories\OrganizationalUnitFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrganizationalUnit newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrganizationalUnit newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrganizationalUnit query()
 */
	class OrganizationalUnit extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read mixed|null $name
 * @method static \Database\Factories\QualificationGradeFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QualificationGrade newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QualificationGrade newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QualificationGrade query()
 */
	class QualificationGrade extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read mixed|null $name
 * @method static \Database\Factories\ReligionFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Religion newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Religion newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Religion query()
 */
	class Religion extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read mixed|null $name
 * @method static \Database\Factories\ScientificDegreeFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScientificDegree newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScientificDegree newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScientificDegree query()
 */
	class ScientificDegree extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read mixed|null $name
 * @method static \Database\Factories\SpecialNeedFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialNeed newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialNeed newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialNeed query()
 */
	class SpecialNeed extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\SpecialityCategory|null $category
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read mixed|null $name
 * @method static \Database\Factories\SpecialityFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Speciality newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Speciality newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Speciality query()
 */
	class Speciality extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read mixed|null $name
 * @method static \Database\Factories\SpecialityCategoryFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialityCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialityCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialityCategory query()
 */
	class SpecialityCategory extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read mixed|null $name
 * @method static \Database\Factories\StudyTypeFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudyType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudyType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudyType query()
 */
	class StudyType extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Carbon\CarbonImmutable|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Carbon\CarbonImmutable|null $created_at
 * @property \Carbon\CarbonImmutable|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role> $roles
 * @property-read int|null $roles_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $teams
 * @property-read int|null $teams_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User permission($permissions, bool $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User role($roles, ?string $guard = null, bool $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User team($teams, bool $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutPermission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutRole($roles, ?string $guard = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutTeam($teams)
 */
	class User extends \Eloquent {}
}

