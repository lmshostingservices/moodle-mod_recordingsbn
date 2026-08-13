<?php
defined('MOODLE_INTERNAL') || die();

function xmldb_recordingsbn_upgrade($oldversion) {
    if ($oldversion < 2024010100) {
        upgrade_mod_savepoint(true, 2024010100, 'recordingsbn');
    }
    return true;
}
