<?php

declare(strict_types=1);

namespace App\Helpers;

use App\Models\Address;
use App\Models\Contact;
use App\Models\Part;

class ResourceStringHelper
{
    public static function address(Address|null $address): string|null
    {
        if (!$address instanceof Address) {
            return null;
        }

        $result = $address->number . ' ' . $address->name . ', ' . $address->postcode;

        if ($address->building) {
            $result .= ', Building ' . $address->building;
        }

        if ($address->floor) {
            $result .= ', Floor ' . $address->floor;
        }

        if ($address->unit) {
            $result .= ', Unit ' . $address->unit;
        }

        return $result;
    }

    public static function contact(Contact|null $contact): string|null
    {
        if (!$contact instanceof Contact) {
            return null;
        }

        $result = $contact->email;

        if ($contact->mobile) {
            $result .= ', Mobile ' . $contact->mobile;
        }

        if ($contact->landline) {
            $result .= ', Landline ' . $contact->landline;
        }

        if ($contact->url) {
            $result .= ', URL ' . $contact->url;
        }

        return $result;
    }

    public static function part(Part|null $part): string|null
    {
        if (!$part instanceof Part) {
            return null;
        }

        $result = $part->manufacturer . ' ' . $part->name;

        if ($part->part_number) {
            $result .= ', ' . $part->part_number;
        }

        if ($part->code) {
            $result .= ', ' . $part->code;
        }

        return $result;
    }
}
