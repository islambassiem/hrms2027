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
 * @property int $id
 * @property int $employee_id
 * @property numeric $balance
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Carbon\CarbonImmutable|null $created_at
 * @property \Carbon\CarbonImmutable|null $updated_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read \App\Models\Employee $employee
 * @method static \Database\Factories\AnnualLeaveBalanceFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AnnualLeaveBalance newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AnnualLeaveBalance newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AnnualLeaveBalance query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AnnualLeaveBalance whereBalance($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AnnualLeaveBalance whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AnnualLeaveBalance whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AnnualLeaveBalance whereEmployeeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AnnualLeaveBalance whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AnnualLeaveBalance whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AnnualLeaveBalance whereUpdatedBy($value)
 */
	class AnnualLeaveBalance extends \Eloquent {}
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
 * @method static \Database\Factories\CategoryFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereNameAr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereNameEn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereUpdatedBy($value)
 */
	class Category extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name_en
 * @property string $name_ar
 * @property string|null $code
 * @property int $sort_order
 * @property string $lang
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Carbon\CarbonImmutable|null $created_at
 * @property \Carbon\CarbonImmutable|null $updated_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read mixed|null $name
 * @method static \Database\Factories\CountryFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereLang($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereNameAr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereNameEn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Country whereUpdatedBy($value)
 */
	class Country extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $employee_id
 * @property string|null $name_en
 * @property string|null $name_ar
 * @property string $identification
 * @property int $gender_id
 * @property \Carbon\CarbonImmutable $date_of_birth
 * @property \App\Enums\FamilyRelationshipEnum $relationship
 * @property int $has_insurance
 * @property int $has_ticket
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Carbon\CarbonImmutable|null $created_at
 * @property \Carbon\CarbonImmutable|null $updated_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read \App\Models\Employee $employee
 * @property-read mixed|null $name
 * @method static \Database\Factories\DependentFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dependent newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dependent newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dependent query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dependent whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dependent whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dependent whereDateOfBirth($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dependent whereEmployeeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dependent whereGenderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dependent whereHasInsurance($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dependent whereHasTicket($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dependent whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dependent whereIdentification($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dependent whereNameAr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dependent whereNameEn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dependent whereRelationship($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dependent whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Dependent whereUpdatedBy($value)
 */
	class Dependent extends \Eloquent {}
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
 * @method static \Database\Factories\DesignationFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Designation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Designation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Designation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Designation whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Designation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Designation whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Designation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Designation whereNameAr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Designation whereNameEn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Designation whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Designation whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Designation whereUpdatedBy($value)
 */
	class Designation extends \Eloquent {}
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
 * @method static \Database\Factories\EducationalSublevelFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalSublevel newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalSublevel newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalSublevel query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalSublevel whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalSublevel whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalSublevel whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalSublevel whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalSublevel whereNameAr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalSublevel whereNameEn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalSublevel whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalSublevel whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalSublevel whereUpdatedBy($value)
 */
	class EducationalSublevel extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int|null $head_id
 * @property string $employee_code
 * @property string $first_name_ar
 * @property string|null $middle_name_ar
 * @property string|null $third_name_ar
 * @property string $last_name_ar
 * @property string|null $name_ar
 * @property string $first_name_en
 * @property string|null $middle_name_en
 * @property string|null $third_name_en
 * @property string $last_name_en
 * @property string|null $name_en
 * @property int $gender_id
 * @property int|null $marital_status_id
 * @property int|null $religion_id
 * @property int $nationality_id
 * @property int|null $place_of_birth_id
 * @property int|null $special_need_id
 * @property int $category_id
 * @property int $department_id
 * @property string|null $email
 * @property string|null $phone
 * @property string|null $avatar
 * @property \Carbon\CarbonImmutable|null $date_of_birth
 * @property \Carbon\CarbonImmutable $joining_date
 * @property \Carbon\CarbonImmutable|null $resignation_date
 * @property string|null $home_telephone_number
 * @property string|null $home_country_identity
 * @property int $is_active
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Carbon\CarbonImmutable|null $created_at
 * @property \Carbon\CarbonImmutable|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Organization> $activeOrganization
 * @property-read int|null $active_organization_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\EmployeeAnnualLeaveEntitlement> $annualLeaveEntitlement
 * @property-read int|null $annual_leave_entitlement_count
 * @property-read \App\Models\Category $category
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\OrganizationalUnit $department
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Designation> $designation
 * @property-read int|null $designation_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Designation> $designations
 * @property-read int|null $designations_count
 * @property-read \App\Models\User|null $editor
 * @property-read \App\Models\Gender $gender
 * @property-read \App\Models\MaritalStatus|null $maritalStatus
 * @property-read mixed|null $name
 * @property-read \App\Models\Country $nationality
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Organization> $organizations
 * @property-read int|null $organizations_count
 * @property-read \App\Models\Religion|null $religion
 * @property-read \App\Models\User $user
 * @method static \Database\Factories\EmployeeFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereAvatar($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereDateOfBirth($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereDepartmentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereEmployeeCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereFirstNameAr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereFirstNameEn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereGenderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereHeadId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereHomeCountryIdentity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereHomeTelephoneNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereJoiningDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereLastNameAr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereLastNameEn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereMaritalStatusId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereMiddleNameAr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereMiddleNameEn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereNameAr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereNameEn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereNationalityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee wherePlaceOfBirthId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereReligionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereResignationDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereSpecialNeedId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereThirdNameAr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereThirdNameEn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Employee whereUserId($value)
 */
	class Employee extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $employee_id
 * @property int $days_per_year
 * @property \Carbon\CarbonImmutable $effective_from
 * @property \Carbon\CarbonImmutable|null $effective_to
 * @property string|null $reason
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Carbon\CarbonImmutable|null $created_at
 * @property \Carbon\CarbonImmutable|null $updated_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @method static \Database\Factories\EmployeeAnnualLeaveEntitlementFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeAnnualLeaveEntitlement newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeAnnualLeaveEntitlement newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeAnnualLeaveEntitlement query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeAnnualLeaveEntitlement whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeAnnualLeaveEntitlement whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeAnnualLeaveEntitlement whereDaysPerYear($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeAnnualLeaveEntitlement whereEffectiveFrom($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeAnnualLeaveEntitlement whereEffectiveTo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeAnnualLeaveEntitlement whereEmployeeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeAnnualLeaveEntitlement whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeAnnualLeaveEntitlement whereReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeAnnualLeaveEntitlement whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EmployeeAnnualLeaveEntitlement whereUpdatedBy($value)
 */
	class EmployeeAnnualLeaveEntitlement extends \Eloquent {}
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
 * @method static \Database\Factories\GpaTypeFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GpaType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GpaType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GpaType query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GpaType whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GpaType whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GpaType whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GpaType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GpaType whereNameAr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GpaType whereNameEn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GpaType whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GpaType whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GpaType whereUpdatedBy($value)
 */
	class GpaType extends \Eloquent {}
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
 * @method static \Database\Factories\IncludedSpecializationFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IncludedSpecialization newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IncludedSpecialization newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IncludedSpecialization query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IncludedSpecialization whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IncludedSpecialization whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IncludedSpecialization whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IncludedSpecialization whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IncludedSpecialization whereNameAr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IncludedSpecialization whereNameEn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IncludedSpecialization whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IncludedSpecialization whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|IncludedSpecialization whereUpdatedBy($value)
 */
	class IncludedSpecialization extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $employee_id
 * @property int $leave_type_id
 * @property \Carbon\CarbonImmutable $start_date
 * @property \Carbon\CarbonImmutable $end_date
 * @property numeric $total_days
 * @property \Carbon\CarbonImmutable|null $event_date
 * @property \App\Enums\WorkflowStatusEnum $status
 * @property string|null $reason
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Carbon\CarbonImmutable|null $created_at
 * @property \Carbon\CarbonImmutable|null $updated_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read \App\Models\Employee $employee
 * @method static \Database\Factories\LeaveRequestFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveRequest newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveRequest newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveRequest query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveRequest whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveRequest whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveRequest whereEmployeeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveRequest whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveRequest whereEventDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveRequest whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveRequest whereLeaveTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveRequest whereReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveRequest whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveRequest whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveRequest whereTotalDays($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveRequest whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveRequest whereUpdatedBy($value)
 */
	class LeaveRequest extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $employee_id
 * @property int $leave_type_id
 * @property int|null $leave_request_id
 * @property \App\Enums\LeaveTransactionTypeEnum $entry_type
 * @property numeric $days
 * @property int $pay_rate
 * @property \Carbon\CarbonImmutable $transaction_date
 * @property string|null $dedupe_key
 * @property string|null $note
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Carbon\CarbonImmutable|null $created_at
 * @property \Carbon\CarbonImmutable|null $updated_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @method static \Database\Factories\LeaveTransactionFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTransaction newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTransaction newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTransaction query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTransaction whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTransaction whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTransaction whereDays($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTransaction whereDedupeKey($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTransaction whereEmployeeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTransaction whereEntryType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTransaction whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTransaction whereLeaveRequestId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTransaction whereLeaveTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTransaction whereNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTransaction wherePayRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTransaction whereTransactionDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTransaction whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTransaction whereUpdatedBy($value)
 */
	class LeaveTransaction extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name_en
 * @property string $name_ar
 * @property string|null $code
 * @property string $method
 * @property string $day_basis
 * @property numeric|null $days_per_event
 * @property int|null $use_within_days
 * @property int|null $max_times_in_service
 * @property int $min_service_months
 * @property string|null $gender
 * @property int $requires_attachment
 * @property int $is_active
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Carbon\CarbonImmutable|null $created_at
 * @property \Carbon\CarbonImmutable|null $updated_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read mixed|null $name
 * @method static \Database\Factories\LeaveTypeFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveType query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveType whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveType whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveType whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveType whereDayBasis($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveType whereDaysPerEvent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveType whereGender($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveType whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveType whereMaxTimesInService($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveType whereMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveType whereMinServiceMonths($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveType whereNameAr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveType whereNameEn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveType whereRequiresAttachment($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveType whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveType whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveType whereUseWithinDays($value)
 */
	class LeaveType extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $leave_type_id
 * @property int $from_day
 * @property int $to_day
 * @property int $pay_percent
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Carbon\CarbonImmutable|null $created_at
 * @property \Carbon\CarbonImmutable|null $updated_at
 * @method static \Database\Factories\LeaveTypeTierFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTypeTier newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTypeTier newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTypeTier query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTypeTier whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTypeTier whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTypeTier whereFromDay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTypeTier whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTypeTier whereLeaveTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTypeTier wherePayPercent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTypeTier whereToDay($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTypeTier whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LeaveTypeTier whereUpdatedBy($value)
 */
	class LeaveTypeTier extends \Eloquent {}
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
 * @method static \Database\Factories\MaritalStatusFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus whereNameAr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus whereNameEn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MaritalStatus whereUpdatedBy($value)
 */
	class MaritalStatus extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name_en
 * @property string $name_ar
 * @property string $id_number
 * @property string $cr_number
 * @property string|null $code
 * @property int $sort_order
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Carbon\CarbonImmutable|null $created_at
 * @property \Carbon\CarbonImmutable|null $updated_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read mixed|null $name
 * @method static \Database\Factories\OrganizationFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Organization newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Organization newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Organization query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Organization whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Organization whereCrNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Organization whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Organization whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Organization whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Organization whereIdNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Organization whereNameAr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Organization whereNameEn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Organization whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Organization whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Organization whereUpdatedBy($value)
 */
	class Organization extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name_en
 * @property string $name_ar
 * @property \App\Enums\OrganizationalUnitTypeEnum|null $type
 * @property int|null $parent_id
 * @property int|null $head_id
 * @property string|null $code
 * @property int $sort_order
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Carbon\CarbonImmutable|null $created_at
 * @property \Carbon\CarbonImmutable|null $updated_at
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
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrganizationalUnit whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrganizationalUnit whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrganizationalUnit whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrganizationalUnit whereHeadId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrganizationalUnit whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrganizationalUnit whereNameAr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrganizationalUnit whereNameEn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrganizationalUnit whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrganizationalUnit whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrganizationalUnit whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrganizationalUnit whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrganizationalUnit whereUpdatedBy($value)
 */
	class OrganizationalUnit extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $employee_id
 * @property int $major_id
 * @property int|null $minor_id
 * @property int|null $educational_sublevel_id
 * @property int|null $included_specialty_id
 * @property string|null $institution_name
 * @property string|null $college_name
 * @property int $scientific_degree_id
 * @property \Carbon\CarbonImmutable|null $graduation_date
 * @property int|null $graduation_country_id
 * @property int $is_last_qualification
 * @property int|null $rating_id
 * @property string|null $gpa
 * @property int|null $gpa_type_id
 * @property int|null $study_type_id
 * @property string|null $city
 * @property int $is_authenticated
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Carbon\CarbonImmutable|null $created_at
 * @property \Carbon\CarbonImmutable|null $updated_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read \App\Models\EducationalSublevel|null $educationalSublevel
 * @property-read \App\Models\GpaType|null $gpaType
 * @property-read \App\Models\ScientificDegree|null $graduationCountry
 * @property-read \App\Models\IncludedSpecialization|null $includedSpecialty
 * @property-read \App\Models\Speciality $major
 * @property-read \App\Models\Speciality|null $minor
 * @property-read \App\Models\QualificationGrade|null $rating
 * @property-read \App\Models\ScientificDegree $scientificDegree
 * @property-read \App\Models\StudyType|null $studyType
 * @method static \Database\Factories\QualificationFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereCollegeName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereEducationalSublevelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereEmployeeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereGpa($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereGpaTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereGraduationCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereGraduationDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereIncludedSpecialtyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereInstitutionName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereIsAuthenticated($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereIsLastQualification($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereMajorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereMinorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereRatingId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereScientificDegreeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereStudyTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereUpdatedBy($value)
 */
	class Qualification extends \Eloquent {}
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
 * @method static \Database\Factories\QualificationGradeFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QualificationGrade newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QualificationGrade newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QualificationGrade query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QualificationGrade whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QualificationGrade whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QualificationGrade whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QualificationGrade whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QualificationGrade whereNameAr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QualificationGrade whereNameEn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QualificationGrade whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QualificationGrade whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QualificationGrade whereUpdatedBy($value)
 */
	class QualificationGrade extends \Eloquent {}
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
 * @method static \Database\Factories\ReligionFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Religion newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Religion newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Religion query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Religion whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Religion whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Religion whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Religion whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Religion whereNameAr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Religion whereNameEn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Religion whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Religion whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Religion whereUpdatedBy($value)
 */
	class Religion extends \Eloquent {}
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
 * @method static \Database\Factories\ScientificDegreeFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScientificDegree newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScientificDegree newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScientificDegree query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScientificDegree whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScientificDegree whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScientificDegree whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScientificDegree whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScientificDegree whereNameAr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScientificDegree whereNameEn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScientificDegree whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScientificDegree whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ScientificDegree whereUpdatedBy($value)
 */
	class ScientificDegree extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $employee_id
 * @property \App\Enums\ShortLeaveRequestTypeEnum $type
 * @property \Carbon\CarbonImmutable $date
 * @property \Carbon\CarbonImmutable $from
 * @property \Carbon\CarbonImmutable $to
 * @property \App\Enums\WorkflowStatusEnum $status
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Carbon\CarbonImmutable|null $created_at
 * @property \Carbon\CarbonImmutable|null $updated_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read \App\Models\Employee $employee
 * @method static \Database\Factories\ShortLeaveRequestFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShortLeaveRequest newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShortLeaveRequest newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShortLeaveRequest query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShortLeaveRequest whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShortLeaveRequest whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShortLeaveRequest whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShortLeaveRequest whereEmployeeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShortLeaveRequest whereFrom($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShortLeaveRequest whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShortLeaveRequest whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShortLeaveRequest whereTo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShortLeaveRequest whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShortLeaveRequest whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ShortLeaveRequest whereUpdatedBy($value)
 */
	class ShortLeaveRequest extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $employee_id
 * @property \Carbon\CarbonImmutable $starts_on
 * @property \Carbon\CarbonImmutable|null $ends_on
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Carbon\CarbonImmutable|null $created_at
 * @property \Carbon\CarbonImmutable|null $updated_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @method static \Database\Factories\SickLeaveCycleFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SickLeaveCycle newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SickLeaveCycle newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SickLeaveCycle query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SickLeaveCycle whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SickLeaveCycle whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SickLeaveCycle whereEmployeeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SickLeaveCycle whereEndsOn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SickLeaveCycle whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SickLeaveCycle whereStartsOn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SickLeaveCycle whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SickLeaveCycle whereUpdatedBy($value)
 */
	class SickLeaveCycle extends \Eloquent {}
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
 * @method static \Database\Factories\SpecialNeedFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialNeed newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialNeed newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialNeed query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialNeed whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialNeed whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialNeed whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialNeed whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialNeed whereNameAr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialNeed whereNameEn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialNeed whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialNeed whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialNeed whereUpdatedBy($value)
 */
	class SpecialNeed extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name_en
 * @property string $name_ar
 * @property int $category_id
 * @property string|null $code
 * @property int $sort_order
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Carbon\CarbonImmutable|null $created_at
 * @property \Carbon\CarbonImmutable|null $updated_at
 * @property-read \App\Models\SpecialityCategory $category
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read mixed|null $name
 * @method static \Database\Factories\SpecialityFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Speciality newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Speciality newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Speciality query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Speciality whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Speciality whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Speciality whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Speciality whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Speciality whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Speciality whereNameAr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Speciality whereNameEn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Speciality whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Speciality whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Speciality whereUpdatedBy($value)
 */
	class Speciality extends \Eloquent {}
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
 * @method static \Database\Factories\SpecialityCategoryFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialityCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialityCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialityCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialityCategory whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialityCategory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialityCategory whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialityCategory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialityCategory whereNameAr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialityCategory whereNameEn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialityCategory whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialityCategory whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SpecialityCategory whereUpdatedBy($value)
 */
	class SpecialityCategory extends \Eloquent {}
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
 * @method static \Database\Factories\StudyTypeFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudyType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudyType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudyType query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudyType whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudyType whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudyType whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudyType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudyType whereNameAr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudyType whereNameEn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudyType whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudyType whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StudyType whereUpdatedBy($value)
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
 * @property-read \App\Models\Employee|null $employee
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
 * @method static \Database\Factories\WorkflowFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workflow newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workflow newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workflow query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workflow whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workflow whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workflow whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workflow whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workflow whereNameAr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workflow whereNameEn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workflow whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workflow whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Workflow whereUpdatedBy($value)
 */
	class Workflow extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $workflow_step_id
 * @property string $actionable_type
 * @property int $actionable_id
 * @property int $actor_id
 * @property int $role_id
 * @property \App\Enums\WorkflowStatusEnum $action
 * @property string|null $comment
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Carbon\CarbonImmutable|null $created_at
 * @property \Carbon\CarbonImmutable|null $updated_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @method static \Database\Factories\WorkflowActionFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowAction newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowAction newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowAction query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowAction whereAction($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowAction whereActionableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowAction whereActionableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowAction whereActorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowAction whereComment($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowAction whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowAction whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowAction whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowAction whereRoleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowAction whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowAction whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowAction whereWorkflowStepId($value)
 */
	class WorkflowAction extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $workflow_id
 * @property string $name_en
 * @property string $name_ar
 * @property string|null $code
 * @property string|null $description
 * @property int $step_order
 * @property int $role_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property \Carbon\CarbonImmutable|null $created_at
 * @property \Carbon\CarbonImmutable|null $updated_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\User|null $editor
 * @property-read mixed|null $name
 * @method static \Database\Factories\WorkflowStepFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowStep newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowStep newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowStep query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowStep whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowStep whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowStep whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowStep whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowStep whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowStep whereNameAr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowStep whereNameEn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowStep whereRoleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowStep whereStepOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowStep whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowStep whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|WorkflowStep whereWorkflowId($value)
 */
	class WorkflowStep extends \Eloquent {}
}

