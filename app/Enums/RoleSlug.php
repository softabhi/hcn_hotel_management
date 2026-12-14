<?php

namespace App\Enums;

enum RoleSlug: string
{
    case SuperAdmin = 'super_admin';
    case OrgAdmin = 'org_admin';
    case PropertyManager = 'property_manager';
    case FrontDesk = 'front_desk';
    case ReservationsAgent = 'reservations_agent';
    case Housekeeping = 'housekeeping';
    case Accountant = 'accountant';
    case Maintenance = 'maintenance';
    case Auditor = 'auditor';
    case SeoMarketer = 'seo_marketer';
    case KitchenChef = 'kitchen_chef';
    case ServiceSteward = 'service_steward';
    case SecurityGuard = 'security_guard';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin / Owner',
            self::OrgAdmin => 'Organization Admin',
            self::PropertyManager => 'Property Manager',
            self::FrontDesk => 'Front Desk / Reception',
            self::ReservationsAgent => 'Reservations Agent',
            self::Housekeeping => 'Housekeeping Staff',
            self::Accountant => 'Accountant / Finance',
            self::Maintenance => 'Maintenance Staff',
            self::Auditor => 'Read-Only Auditor',
            self::SeoMarketer => 'SEO & Digital Marketing',
            self::KitchenChef => 'Kitchen & KOT Chef',
            self::ServiceSteward => 'Restaurant & Room Order Staff',
            self::SecurityGuard => 'Security & Gate Guard',
        };
    }

    public function isGlobalScope(): bool
    {
        return in_array($this, [self::SuperAdmin, self::OrgAdmin], true);
    }
}
