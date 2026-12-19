<?php

namespace App\Enums;

enum OrganizationalUnitTypeEnum: string
{
    case DEPARTMENT = 'department';

    case COLLEGE = 'college';

    case UNIT = 'unit';

    case COMMITTEE = 'committee';
}
