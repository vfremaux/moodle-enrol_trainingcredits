<?php

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

defined('MOODLE_INTERNAL') || die();

$ADMIN->add('users', new admin_externalpage('enroltrainingcreditssettings', get_string('settings'),
        new moodle_url('/enrol/trainingcredits/usercredits.php'), 'enrol/trainingcredits:managecredits'));
