<?php

namespace App;

enum EstatsEnum:string
{
    case PLANIFICACIO = 'PLANIFICACIO';
    case EN_CURS = 'EN_CURS';
    case PAUSAT = 'PAUSAT';
    case FINALITZAT = 'FINALITZAT';
    case CANCELAT = 'CANCELAT';
}
