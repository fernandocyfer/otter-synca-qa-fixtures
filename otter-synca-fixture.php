<?php
/**
 * Plugin Name: OtterSynca QA Fixture
 * Description: Inert fixture for deployment validation in isolated WordPress sites.
 * Version: 1.0.0
 * License: GPL-2.0-or-later
 */
if (!defined('ABSPATH')) { exit; }
function otter_synca_qa_fixture_version() { return '1.0.0'; }
add_shortcode('otter_synca_qa_fixture', 'otter_synca_qa_fixture_version');
