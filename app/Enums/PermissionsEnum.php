<?php

namespace App\Enums;

enum PermissionsEnum: string
{
    case GENDER_VIEW_ANY = 'view any gender';

    case GENDER_VIEW = 'view a gender';

    case GENDER_CREATE = 'create a gender';

    case GENDER_UPDATE = 'update a gender';

    case GENDER_DELETE = 'delete a gender';

    case COUNTRY_VIEW_ANY = 'view any country';

    case COUNTRY_VIEW = 'view a country';

    case COUNTRY_CREATE = 'create a country';

    case COUNTRY_UPDATE = 'update a country';

    case COUNTRY_DELETE = 'delete a country';

    case MARITAL_STATUS_VIEW_ANY = 'view any marital status';

    case MARITAL_STATUS_VIEW = 'view a marital status';

    case MARITAL_STATUS_CREATE = 'create a marital status';

    case MARITAL_STATUS_UPDATE = 'update a marital status';

    case MARITAL_STATUS_DELETE = 'delete a marital status';

    case RELIGION_VIEW_ANY = 'view any religion';

    case RELIGION_VIEW = 'view a religion';

    case RELIGION_CREATE = 'create a religion';

    case RELIGION_UPDATE = 'update a religion';

    case RELIGION_DELETE = 'delete a religion';

    case SPECIAL_NEED_VIEW_ANY = 'view any special need';

    case SPECIAL_NEED_VIEW = 'view a special need';

    case SPECIAL_NEED_CREATE = 'create a special need';

    case SPECIAL_NEED_UPDATE = 'update a special need';

    case SPECIAL_NEED_DELETE = 'delete a special need';

    case CATEGORY_VIEW_ALL = 'view all categories';

    case CATEGORY_VIEW = 'view a category';

    case CATEGORY_CREATE = 'create a category';

    case CATEGORY_UPDATE = 'update a category';

    case CATEGORY_DELETE = 'delete a category';

    case ORGANIZATION_VIEW_ALL = 'view all organizations';

    case ORGANIZATION_VIEW = 'view an organization';

    case ORGANIZATION_CREATE = 'create an organization';

    case ORGANIZATION_UPDATE = 'update an organization';

    case ORGANIZATION_DELETE = 'delete an organization';

    case ORGANIZATIONAL_UNIT_VIEW_ALL = 'view all organizational_units';

    case ORGANIZATIONAL_UNIT_VIEW = 'view an organizational_units';

    case ORGANIZATIONAL_UNIT_CREATE = 'create an organizational_units';

    case ORGANIZATIONAL_UNIT_UPDATE = 'update an organizational_units';

    case ORGANIZATIONAL_UNIT_DELETE = 'delete an organizational_units';

    case EMPLOYEE_VIEW_ANY = 'view any employee';

    case EMPLOYEE_VIEW = 'view an employee';

    case EMPLOYEE_CREATE = 'create an employee';

    case EMPLOYEE_UPDATE = 'update an employee';

    case DESIGNATION_VIEW_ALL = 'view all designations';

    case DESIGNATION_VIEW = 'view an designation';

    case DESIGNATION_CREATE = 'create an designation';

    case DESIGNATION_UPDATE = 'update an designation';

    case DESIGNATION_DELETE = 'delete an designation';

    case EDUCATIONAL_SUBLEVEL_VIEW_ALL = 'view all educational sublevels';

    case EDUCATIONAL_SUBLEVEL_VIEW = 'view an educational sublevel';

    case EDUCATIONAL_SUBLEVEL_CREATE = 'create an educational sublevel';

    case EDUCATIONAL_SUBLEVEL_UPDATE = 'update an educational sublevel';

    case EDUCATIONAL_SUBLEVEL_DELETE = 'delete an educational sublevel';

    case INCLUDEDSPECIALIZATION_VIEW_ALL = 'view all included specializations';

    case INCLUDEDSPECIALIZATION_VIEW = 'view an included specialization';

    case INCLUDEDSPECIALIZATION_CREATE = 'create an included specialization';

    case INCLUDEDSPECIALIZATION_UPDATE = 'update an included specialization';

    case INCLUDEDSPECIALIZATION_DELETE = 'delete an included specialization';

    case SCIENTIFICDEGREE_VIEW_ALL = 'view all Scientific Degreea';

    case SCIENTIFICDEGREE_VIEW = 'view a Scientific degree';

    case SCIENTIFICDEGREE_CREATE = 'create a Scientific degree';

    case SCIENTIFICDEGREE_UPDATE = 'update a Scientific degree';

    case SCIENTIFICDEGREE_DELETE = 'delete a Scientific degree';

    case QUALIFICATION_GRADE_VIEW_ALL = 'view all qualification grades';

    case QUALIFICATION_GRADE_VIEW = 'view a qualification grade';

    case QUALIFICATION_GRADE_CREATE = 'create a qualification grade';

    case QUALIFICATION_GRADE_UPDATE = 'update a qualification grade';

    case QUALIFICATION_GRADE_DELETE = 'delete a qualification grade';

    case GPA_TYPE_VIEW_ALL = 'view all gpa types';

    case GPA_TYPE_VIEW = 'view a gpa type';

    case GPA_TYPE_CREATE = 'create a gpa type';

    case GPA_TYPE_UPDATE = 'update a gpa type';

    case GPA_TYPE_DELETE = 'delete a gpa type';

    case STUDY_TYPES_VIEW_ALL = 'view all study types';

    case STUDY_TYPES_VIEW = 'view a study type';

    case STUDY_TYPES_CREATE = 'create a study type';

    case STUDY_TYPES_UPDATE = 'update a study type';

    case STUDY_TYPES_DELETE = 'delete a study type';

    case SPECIALITY_CATEGORY_VIEW_ALL = 'view all speciality categories';

    case SPECIALITY_CATEGORY_VIEW = 'view a speciality category';

    case SPECIALITY_CATEGORY_CREATE = 'create a speciality category';

    case SPECIALITY_CATEGORY_UPDATE = 'update a speciality category';

    case SPECIALITY_CATEGORY_DELETE = 'delete a speciality category';

    case SPECIALITY_VIEW_ALL = 'view all specialities';

    case SPECIALITY_VIEW = 'view a speciality';

    case SPECIALITY_CREATE = 'create a speciality';

    case SPECIALITY_UPDATE = 'update a speciality';

    case SPECIALITY_DELETE = 'delete a speciality';

    case QUALIFICATION_VIEW_ALL = 'view all qualifications';

    case QUALIFICATION_VIEW = 'view a qualification';

    case QUALIFICATION_CREATE = 'create a qualification';

    case QUALIFICATION_UPDATE = 'update a qualification';

    case QUALIFICATION_DELETE = 'delete a qualification';

    case DEPENDENT_VIEW_ALL = 'view all dependents';

    case DEPENDENT_VIEW = 'view a dependent';

    case DEPENDENT_CREATE = 'create a dependent';

    case DEPENDENT_UPDATE = 'update a dependent';

    case DEPENDENT_DELETE = 'delete a dependent';

    case LEAVE_REQUEST_VIEW_ALL = 'view all leave requests';

    case LEAVE_REQUEST_VIEW = 'view a leave request';

    case LEAVE_REQUEST_CREATE = 'create a leave request';

    case LEAVE_REQUEST_UPDATE = 'update a leave request';

    case LEAVE_REQUEST_DELETE = 'delete a leave request';

    case LEAVE_TRANSACTION_CREATE = 'create a leave transaction';

    case SHORT_LEAVE_REQUEST_VIEW_ALL = 'view all short leave requests';

    case SHORT_LEAVE_REQUEST_VIEW = 'view a short leave request';

    case SHORT_LEAVE_REQUEST_CREATE = 'create a short leave request';

    case SHORT_LEAVE_REQUEST_UPDATE = 'update a short leave request';

    case SHORT_LEAVE_REQUEST_DELETE = 'delete a short leave request';

    case SHORT_LEAVE_TRANSACTION_CREATE = 'create a short leave transaction';

}
