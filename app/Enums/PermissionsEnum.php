<?php

namespace App\Enums;

enum PermissionsEnum: string
{
    case GENDER_VIEW_ANY = 'gender view any';
    case GENDER_STORE = 'gender store';
    case GENDER_UPDATE = 'gender update';
    case GENDER_DELETE = 'gender delete';
}
