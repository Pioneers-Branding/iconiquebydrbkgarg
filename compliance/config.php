<?php
/**
 * Central compliance settings (DPDP Act 2023 / DPDP Rules 2025 / NMC).
 * Edit values here; every page, the Privacy Policy, the cookie banner and
 * the form consent notices read from this one file.
 */
if (!defined('ICK_COMPLIANCE_CONFIG')) {
    define('ICK_COMPLIANCE_CONFIG', 1);

    $ICK = array(
        'site_url'        => 'https://www.iconiquebydrbkgarg.com',
        'clinic_name'     => 'Iconique by Dr. B.K. Garg',
        'doctor_name'     => 'Dr. B.K. Garg',
        // State Medical Council / NMC registration number, e.g. "DMC/R/12345". Shown on the Disclaimer page when filled in.
        'doctor_reg_no'   => '',
        'phone'           => '+91 98181 52059',
        'addresses'       => array(
            'A-13, Pamposh Enclave, Next to GK-1, New Delhi 110048',
            'G-16, Sushant Lok 2, Near Hong Kong Bazar, Sector 57, Gurugram 122002',
        ),
        // Person who answers privacy questions / grievances (DPDP Act s.5(1)(ii), s.8(10)).
        // TODO (clinic): fill in a monitored email address and the contact person's name.
        'grievance_name'  => '',
        'grievance_email' => '',
        'policy_updated'  => '23 November 2026',
    );

    // Bump this when the cookie categories or the policy change materially; visitors are asked again.
    define('ICK_CONSENT_VERSION', '2026-11-23');
}
