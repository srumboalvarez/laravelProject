<?php

namespace App;

enum EstatTicketEnum:string
{
    case NOU = 'NOU';
    case ASSIGNAT = 'ASSIGNAT';
    case EN_PROGRES = 'EN_PROGRES';
    case EN_REVISIO = 'EN_REVISIO';
    case TANCAT = 'TANCAT';
}
