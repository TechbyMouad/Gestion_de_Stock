<?php
// articleController.php

function verifierDates($dateFabrication, $dateExpiration) {
    if (empty($dateFabrication)) {
        return ['valide' => false, 'message' => 'يرجى إدخال تاريخ الصنع'];
    }
    if (empty($dateExpiration)) {
        return ['valide' => false, 'message' => 'يرجى إدخال تاريخ الانتهاء'];
    }

    $timestampFabrication = strtotime($dateFabrication);
    $timestampExpiration = strtotime($dateExpiration);

    if ( $timestampFabrication <= $timestampExpiration ) {
        return ['valide' => false, 'message' => "La date d'expiration doit être après la date de fabrication"];
    }

    return ['valide' => true, 'message' => ''];

}




