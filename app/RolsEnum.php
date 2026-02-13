<?php

namespace App;

enum RolsEnum: string
{
    case GESTOR = 'GESTOR';
    case DESENVOLUPADOR = 'DESENVOLUPADOR';
    case CLIENT = 'CLIENT';
    case ADMIN = 'ADMIN';
}
