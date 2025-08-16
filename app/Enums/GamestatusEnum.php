<?php

namespace App\Enums;

enum GamestatusEnum:string
{
    case EN_COURS = "En cours";
    case TERMINE = "Terminé";
    case A_VENIR = "A venir";
    case REPPORTER = "Repporté";
    case ANNULE = "Annulé";
}
