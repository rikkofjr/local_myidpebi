<?php
require_once(__DIR__ . '/../../../config.php');
require_once(__DIR__ . '/../lib.php');

global $DB, $USER, $PAGE, $OUTPUT;

require_login();

$context = context_system::instance();
require_capability('local/myidpebi:manageidp', $context);

$idp_id = required_param('id', PARAM_INT);
$url = new moodle_url('/local/myidpebi/admin/edit_atasanidp.php', ['id' => $idp_id]);

$PAGE->set_url($url);
$PAGE->set_context($context);
$PAGE->set_title(get_string('myidpebi:reassignsupervisor', 'local_myidpebi'));
$PAGE->set_heading(get_string('myidpebi:reassignsupervisor', 'local_myidpebi'));

$idp = $DB->get_record_sql(
    "SELECT i.id, i.userid, i.atasan_id, i.nama_idp, i.status,
            owner.firstname AS ownerfirstname, owner.lastname AS ownerlastname,
            owner.username AS ownerusername,
            assigned.firstname AS assignedfirstname, assigned.lastname AS assignedlastname,
            assigned.username AS assignedusername
       FROM {local_myidpebi} i
       JOIN {user} owner ON owner.id = i.userid
  LEFT JOIN {user} assigned ON assigned.id = i.atasan_id
      WHERE i.id = :id",
    ['id' => $idp_id],
    MUST_EXIST
);

$userfieldsapi = \core_user\fields::for_name();
$namefieldslist = implode(', ', $userfieldsapi->get_required_fields());
$namefieldssql = $userfieldsapi->get_sql('u', false, '', '', false)->selects;

$error = '';
$selecteduserid = optional_param('new_atasan_id', 0, PARAM_INT);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && optional_param('action', '', PARAM_ALPHA) === 'save') {
    require_sesskey();

    $reason = trim(optional_param('reason', '', PARAM_TEXT));
    $newuser = $selecteduserid
        ? $DB->get_record('user', ['id' => $selecteduserid, 'deleted' => 0, 'suspended' => 0],
            'id, username, ' . $namefieldslist)
        : false;

    if (!$newuser) {
        $error = get_string('myidpebi:invalidnewsupervisor', 'local_myidpebi');
    } else if ((int)$newuser->id === (int)$idp->userid) {
        $error = get_string('myidpebi:supervisorcannotbeself', 'local_myidpebi');
    } else if ((int)$newuser->id === (int)$idp->atasan_id) {
        $error = get_string('myidpebi:supervisorunchanged', 'local_myidpebi');
    } else if ($reason === '') {
        $error = get_string('myidpebi:reassignmentreasonrequired', 'local_myidpebi');
    } else {
        $oldname = trim($idp->assignedfirstname . ' ' . $idp->assignedlastname);
        if ($oldname === '') {
            $oldname = get_string('myidpebi:unknownsupervisor', 'local_myidpebi');
        } else {
            $oldname .= ' (' . $idp->assignedusername . ')';
        }

        $newname = fullname($newuser) . ' (' . $newuser->username . ')';
        $lognotes = get_string('myidpebi:supervisorreassignmentlog', 'local_myidpebi', (object)[
            'old' => $oldname,
            'new' => $newname,
            'reason' => $reason,
        ]);

        $transaction = $DB->start_delegated_transaction();
        $DB->set_field('local_myidpebi', 'atasan_id', $newuser->id, ['id' => $idp->id]);
        local_myidpebi_add_log(
            $idp->id,
            $USER->id,
            'reassign_atasan',
            (int)$idp->status,
            (int)$idp->status,
            $lognotes
        );
        $transaction->allow_commit();

        //catat ke log moodle event
        $event = \local_myidpebi\event\idp_reassign_atasan::create([
            'objectid' => (int)$idp->id,
            'context' => $context,
            'userid' => (int)$USER->id,
            'relateduserid' => (int)$idp->userid,
            'other' => [
                'oldsupervisorid' => (int)$idp->atasan_id,
                'newsupervisorid' => (int)$newuser->id,
                // 'reason' => $reason,
            ],
        ]);
        $event->trigger();

        redirect(
            $url,
            get_string('myidpebi:supervisorreassignmentsuccess', 'local_myidpebi'),
            null,
            \core\output\notification::NOTIFY_SUCCESS
        );
    }
}

$users = $DB->get_records_sql(
    "SELECT u.id, u.username, {$namefieldssql}
       FROM {user} u
      WHERE u.deleted = 0 AND u.suspended = 0 AND u.id <> :ownerid
   ORDER BY u.firstname, u.lastname, u.username",
    ['ownerid' => $idp->userid]
);
$useroptions = [];
foreach ($users as $user) {
    $useroptions[$user->id] = fullname($user) . ' (' . $user->username . ')';
}

$statusinfo = local_myidpebi_get_status_info($idp->status);
$assignedname = trim($idp->assignedfirstname . ' ' . $idp->assignedlastname);
if ($assignedname === '') {
    $assignedname = get_string('myidpebi:unknownsupervisor', 'local_myidpebi');
} else {
    $assignedname .= ' (' . $idp->assignedusername . ')';
}

echo $OUTPUT->header();

echo html_writer::start_div('container mt-4');
echo html_writer::link(
    new moodle_url('/local/myidpebi/admin/monitor.php'),
    get_string('myidpebi:backtomonitoring', 'local_myidpebi'),
    ['class' => 'btn btn-secondary mb-3']
);

echo html_writer::tag('p', get_string('myidpebi:supervisorreassignmenthelp', 'local_myidpebi'), [
    'class' => 'alert alert-info',
]);

echo html_writer::start_tag('table', ['class' => 'table table-bordered']);
$rows = [
    get_string('myidpebi:idpprogram', 'local_myidpebi') => html_writer::link(
        new moodle_url('/local/myidpebi/view_details.php', ['id' => $idp->id]),
        s($idp->nama_idp)       
    ),
    get_string('myidpebi:idpowner', 'local_myidpebi') => s($idp->ownerfirstname . ' ' . $idp->ownerlastname)
        . ' (' . s($idp->ownerusername) . ')',
    get_string('myidpebi:idpstatus', 'local_myidpebi') => $statusinfo->badge,
    get_string('myidpebi:currentsupervisor', 'local_myidpebi') => s($assignedname),
];
foreach ($rows as $label => $value) {
    echo html_writer::tag('tr',
        html_writer::tag('th', $label) . html_writer::tag('td', $value)
    );
}
echo html_writer::end_tag('table');

if ($error !== '') {
    echo $OUTPUT->notification($error, 'error');
}

echo html_writer::start_tag('form', [
    'method' => 'post',
    'action' => $url->out(false),
]);
echo html_writer::empty_tag('input', [
    'type' => 'hidden',
    'name' => 'sesskey',
    'value' => sesskey(),
]);
echo html_writer::empty_tag('input', [
    'type' => 'hidden',
    'name' => 'action',
    'value' => 'save',
]);
// Form fields untuk atasan idp yang akan menghandle IDP karyawan tersebut
echo html_writer::start_div('form-group');
echo html_writer::tag('label', get_string('myidpebi:newsupervisor', 'local_myidpebi'), [
    'for' => 'new_atasan_id',
]);
echo html_writer::select(
    $useroptions,
    'new_atasan_id',
    $selecteduserid,
    ['' => get_string('choosedots')],
    ['class' => 'form-control', 'required' => 'required', 'id' => 'new_atasan_id']
);
echo html_writer::end_div();


// Form field untuk alasan penggantian atasan/pembimbing IDP
echo html_writer::start_div('form-group');
echo html_writer::tag('label', get_string('myidpebi:reassignmentreason', 'local_myidpebi'), [
    'for' => 'reason',
]);
echo html_writer::tag('textarea', s(optional_param('reason', '', PARAM_TEXT)), [
    'name' => 'reason',
    'id' => 'reason',
    'class' => 'form-control',
    'rows' => 4,
    'required' => 'required',
]);
echo html_writer::end_div();
echo html_writer::tag('button', get_string('savechanges'), [
    'type' => 'submit',
    'class' => 'btn btn-primary',
]);
echo html_writer::end_tag('form');
echo html_writer::end_div();

//penambahan script untuk mengaktifkan fitur autocomplete pada select box

$PAGE->requires->js_call_amd('core/form-autocomplete', 'enhance', [
    '#new_atasan_id',
    false,
    null,
    get_string('myidpebi:supervisorsearchplaceholder', 'local_myidpebi'),
    false,
    true,
]);

echo $OUTPUT->footer();