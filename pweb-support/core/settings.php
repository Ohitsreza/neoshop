<?php
if (isset($_POST['nirweb_support_op']) && wp_verify_nonce($_POST['nirweb_support_op'], 'nirweb_support_op_act')) {

    foreach ($_POST as $kry => $item) {
        if ($kry != 'nirweb_support_op' || $kry != '_wp_http_referer') {
            update_option($kry, wp_kses_post($item));
        }

    }
}


function ticket_text_var_wpyartick()
{

    echo '<div class ="info_set_text_body">';
    echo '<h2 style="margin-bottom:20px;color:#ff0000">' . esc_html__('Help to create email text', 'pweb-support') . '</h2>';
    echo '<p><span style="width:120px;display:inline-block">' . esc_html__('ticket number', 'pweb-support') . '</span> <code>{{ticket_id}}</code></p>';
    echo '<p><span style="width:120px;display:inline-block">' . esc_html__('ticket title', 'pweb-support') . '</span><code>{{ticket_title}}</code></p>';
    echo '<p><span style="width:120px;display:inline-block">' . esc_html__('name support', 'pweb-support') . '</span><code>{{ticket_poshtiban}}</code></p>';
    echo '<p><span style="width:120px;display:inline-block">' . esc_html__('name department', 'pweb-support') . '</span><code>{{ticket_dep}}</code></p>';
    echo '<p><span style="width:120px;display:inline-block">' . esc_html__('Priority', 'pweb-support') . '</span> <code>{{ticket_pri}}</code></p>';
    echo '<p><span style="width:120px;display:inline-block">' . esc_html__('status', 'pweb-support') . '</span> <code>{{ticket_stu}}</code></p>';
    echo '</div>';
}
function ticket_text_var_nirwebtick_sms()
{
    echo '<div class ="info_set_text_body">';
    echo '<h2 style="margin-bottom:20px;color:#ff0000">' . __('Help to create text', 'pweb-support') . '</h2>';
    echo '<p><span style="width:120px;display:inline-block">' . __('Ticket ID', 'pweb-support') . '</span> <code class="tooltipe">
        <span class="text">{{ticket_id}}</span>
    </code></p>';
    echo '<p><span style="width:120px;display:inline-block">' . __('Title', 'pweb-support') . ' </span><code class="tooltipe">
        <span class="text">{{ticket_title}}</span>
    </code></p>';
    echo '<p><span style="width:120px;display:inline-block">' . __('Support Name', 'pweb-support') . '</span><code class="tooltipe">
        <span class="text">{{ticket_poshtiban}}</span>
    </code></p>';
    echo '<p><span style="width:120px;display:inline-block">' . __('Sender Name', 'pweb-support') . '</span> <code class="tooltipe">
        <span class="text">{{user_name}}</span>
    </code></p>';
    echo '<p><span style="width:120px;display:inline-block">' . __('Department', 'pweb-support') . ' </span><code class="tooltipe">
        <span class="text">{{ticket_dep}}</span>
    </code></p>';
    echo '</div>';
}
?>
