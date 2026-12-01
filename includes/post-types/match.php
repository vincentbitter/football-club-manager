<?php

// Exit if accessed directly.
if (! defined('ABSPATH')) {
    exit;
}

// Register Custom Post Type: Match
function fcmanager_register_match_post_type()
{
    register_post_type(
        'fcmanager_match',
        array(
            'labels'        => array(
                'name'          => __('Matches', 'football-club-manager'),
                'singular_name' => __('Match', 'football-club-manager'),
                'add_new_item'     => __('New match', 'football-club-manager'),
                'edit_item' => __('Edit match', 'football-club-manager'),
                'not_found' => __('No matches found', 'football-club-manager'),
                'not_found_in_trash' => __('No matches found in the trash', 'football-club-manager'),
                'search_items' => __('Search match', 'football-club-manager'),
            ),
            'show_ui'       => true,
            'show_in_menu' => false,
            'show_in_rest' => true,
            'supports'      => array(''),
        )
    );
}

add_action('rest_api_init', function () {
    register_rest_field(
        'fcmanager_match',
        'meta',
        array(
            'get_callback' => function ($post) {
                return get_post_meta($post['id']);
            },
            'schema' => null,
        )
    );
});

// Unregister Custom Post Type: Match
function fcmanager_unregister_match_post_type()
{
    unregister_post_type('fcmanager_match');
}

// Add custom meta boxes to match
function fcmanager_add_match_meta_boxes()
{
    add_meta_box(
        'fcmanager_match_meta_box',
        __('Match information', 'football-club-manager'),
        'fcmanager_render_match_meta_box',
        'fcmanager_match',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'fcmanager_add_match_meta_boxes');

function fcmanager_get_match_status($post_id)
{
    $status = get_post_meta($post_id, '_fcmanager_match_status', true);
    return is_string($status) && in_array($status, FCManager_MatchStatus::values(), true) ? $status : FCManager_MatchStatus::UNKNOWN;
}

// Render match meta box
function fcmanager_render_match_meta_box($post)
{
    // Retrieve current meta values
    $status = fcmanager_get_match_status($post->ID);
    $scores_enabled = FCManager_MatchStatus::allows_scores($status);
    $date = get_post_meta($post->ID, '_fcmanager_match_date', true);
    $starttime = get_post_meta($post->ID, '_fcmanager_match_starttime', true);
    $endtime = get_post_meta($post->ID, '_fcmanager_match_endtime', true);
    $team = get_post_meta($post->ID, '_fcmanager_match_team', true);
    $opponent = get_post_meta($post->ID, '_fcmanager_match_opponent', true);
    $away = intval(get_post_meta($post->ID, '_fcmanager_match_away', true));
    $goals_for = get_post_meta($post->ID, '_fcmanager_match_goals_for', true);
    $goals_against = get_post_meta($post->ID, '_fcmanager_match_goals_against', true);
    $goals_for_final = get_post_meta($post->ID, '_fcmanager_match_goals_for_final', true);
    $goals_against_final = get_post_meta($post->ID, '_fcmanager_match_goals_against_final', true);
    $referee = get_post_meta($post->ID, '_fcmanager_match_referee', true);
    $pool = $post->post_parent;

    if ($away !== 0 && $away !== 1)
        $away = 0;

    $team_options = fcmanager_get_teams();
    $referee_options = fcmanager_get_referees();
    $pools = fcmanager_get_pools($pool ? [$pool] : []);
    $competitions = fcmanager_get_competitions($pool ? [(new FCManager_Pool($pool))->competition_id()] : []);
    $competitions = array_combine(
        array_map(fn($comp) => $comp->id(), $competitions),
        array_map(fn($comp) => $comp->to_string(), $competitions)
    );
    $pools = array_filter($pools, fn($pool) => array_key_exists($pool->competition_id(), $competitions));
    $pool_options = array_combine(
        array_map(fn($pool) => $pool->id(), $pools),
        array_map(fn($pool) => $competitions[$pool->competition_id()] . ' - ' . $pool->to_string(), $pools)
    );
    uasort($pool_options, fn($a, $b) => strtolower($a) > strtolower($b));

    // Show form
    wp_nonce_field('fcmanager_save_match_meta_box', 'fcmanager_match_meta_box_nonce');
?>
    <table style="width: 464px; margin: 20px 0;" role="presentation">
        <thead>
            <tr>
                <th><label for="fcmanager_match_pool"><?php esc_attr_e('Pool', 'football-club-manager'); ?></label></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <select style="width: 100%" id="fcmanager_match_pool" name="fcmanager_match_pool">
                        <option value=""></option>
                        <?php foreach ($pool_options as $id => $name) : ?>
                            <option value="<?php echo esc_attr($id); ?>" <?php selected($pool, $id); ?>><?php echo esc_html($name); ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
        </tbody>
    </table>
    <table style="width: 464px;" role="presentation">
        <thead>
            <tr>
                <th><label for="fcmanager_match_date"><?php esc_attr_e('Date', 'football-club-manager'); ?></label></th>
                <th><label for="fcmanager_match_starttime"><?php esc_attr_e('From', 'football-club-manager'); ?></label></th>
                <th><label for="fcmanager_match_endtime"><?php esc_attr_e('Till', 'football-club-manager'); ?></label></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><input style="width: 100%;" type="date" id="fcmanager_match_date" name="fcmanager_match_date" value="<?php echo esc_attr($date); ?>"></td>
                <td><input style="width: 100%;" type="time" id="fcmanager_match_starttime" name="fcmanager_match_starttime" value="<?php echo esc_attr($starttime); ?>"></td>
                <td><input style="width: 100%;" type="time" id="fcmanager_match_endtime" name="fcmanager_match_endtime" value="<?php echo esc_attr($endtime); ?>"></td>
            </tr>
        </tbody>
    </table>
    <table style="width: 464px; margin: 20px 0;" role="presentation">
        <thead>
            <tr>
                <th><label for="fcmanager_match_status"><?php esc_attr_e('Status', 'football-club-manager'); ?></label></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <select style="width: 100%" id="fcmanager_match_status" name="fcmanager_match_status">
                        <?php foreach (FCManager_MatchStatus::values() as $value) : ?>
                            <option value="<?php echo esc_attr($value); ?>" data-allows-scores="<?php echo esc_attr(FCManager_MatchStatus::allows_scores($value) ? 'true' : 'false'); ?>" <?php selected($status, $value); ?>><?php echo esc_html(FCManager_MatchStatus::__($value)); ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
        </tbody>
    </table>
    <table style="width: 464px; margin: 20px 0;" role="presentation">
        <tbody>
            <tr>
                <td style="text-align: right;">
                    <label for="fcmanager_match_home">
                        <input type="radio" id="fcmanager_match_home" name="fcmanager_match_away" value="0" <?php checked($away, 0); ?>>
                        <?php esc_html_e('Home game', 'football-club-manager'); ?>
                    </label>
                </td>
                <td style="width: 16px"></td>
                <td>
                    <label for="fcmanager_match_away">
                        <input type="radio" id="fcmanager_match_away" name="fcmanager_match_away" value="1" <?php checked($away, 1); ?>>
                        <?php esc_html_e('Away game', 'football-club-manager'); ?>
                    </label>
                </td>

        </tbody>
    </table>
    <table style="width: 464px;" role="presentation">
        <thead>
            <tr>
                <th style="width: 150px; text-align: right;"><label for="fcmanager_match_team"><?php esc_html_e('Team', 'football-club-manager'); ?></label></th>
                <th style="width: 73px; text-align: right;"><label for="fcmanager_match_goals_for"><?php esc_html_e('Goals', 'football-club-manager'); ?></label></th>
                <th></th>
                <th style="width: 73px; text-align: left;"><label for="fcmanager_match_goals_against"><?php esc_html_e('Goals', 'football-club-manager'); ?></label></th>
                <th style="width: 150px; text-align: left;"><label for="fcmanager_match_opponent"><?php esc_html_e('Opponent', 'football-club-manager'); ?></label></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="text-align: right">
                    <select style="width: 100%" id="fcmanager_match_team" name="fcmanager_match_team">
                        <?php foreach ($team_options as $team_option) : ?>
                            <option value="<?php echo esc_attr($team_option->ID); ?>" <?php selected($team, $team_option->ID); ?>><?php echo esc_html($team_option->post_title); ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td style="text-align: right;"><input style="width: 100%" type="number" id="fcmanager_match_goals_for" name="fcmanager_match_goals_for" value="<?php echo esc_attr($goals_for); ?>" <?php disabled(!$scores_enabled); ?>></td>
                <td style="text-align: center;">-</td>
                <td><input style="width: 100%" type="number" id="fcmanager_match_goals_against" name="fcmanager_match_goals_against" value="<?php echo esc_attr($goals_against); ?>" <?php disabled(!$scores_enabled); ?>></td>
                <td><input style="width: 100%" type="text" id="fcmanager_match_opponent" name="fcmanager_match_opponent" value="<?php echo esc_attr($opponent); ?>"></td>
            </tr>
            <tr>
                <td style="text-align: right;"><?php esc_html_e('Final score', 'football-club-manager'); ?></td>
                <td style="text-align: right;"><input style="width: 100%" type="number" id="fcmanager_match_goals_for_final" name="fcmanager_match_goals_for_final" value="<?php echo esc_attr($goals_for_final); ?>" <?php disabled(!$scores_enabled); ?>></td>
                <td style="text-align: center;">-</td>
                <td><input style="width: 100%;" type="number" id="fcmanager_match_goals_against_final" name="fcmanager_match_goals_against_final" value="<?php echo esc_attr($goals_against_final); ?>" <?php disabled(!$scores_enabled); ?>></td>
                <td></td>
            </tr>
        </tbody>
    </table>
    <table style="width: 464px; margin: 20px 0;" role="presentation">
        <thead>
            <tr>
                <th><label for="fcmanager_match_referee"><?php esc_attr_e('Referee', 'football-club-manager'); ?></label></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <select style="width: 100%" id="fcmanager_match_referee" name="fcmanager_match_referee">
                        <option value=""></option>
                        <?php foreach ($referee_options as $referee_option) : ?>
                            <option value="<?php echo esc_attr($referee_option->ID); ?>" <?php selected($referee, $referee_option->ID); ?>><?php echo esc_html($referee_option->post_title); ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
        </tbody>
    </table>
<?php
}

// Save match meta box
function fcmanager_save_match_meta_box($post_id)
{
    // Check post type
    if (get_post_type($post_id) !== 'fcmanager_match')
        return;

    // Check nonce
    if (!array_key_exists('fcmanager_match_meta_box_nonce', $_POST) || !check_admin_referer('fcmanager_save_match_meta_box', 'fcmanager_match_meta_box_nonce'))
        return;

    // Check permissions
    if (! current_user_can('edit_post', $post_id))
        return;

    $status = fcmanager_get_match_status($post_id);
    if (array_key_exists('fcmanager_match_status', $_POST) && is_string($_POST['fcmanager_match_status'])) {
        $submitted_status = sanitize_key(wp_unslash($_POST['fcmanager_match_status']));
        $status = in_array($submitted_status, FCManager_MatchStatus::values(), true) ? $submitted_status : FCManager_MatchStatus::UNKNOWN;
        update_post_meta($post_id, '_fcmanager_match_status', $status);
    }

    // Save meta values
    if (array_key_exists('fcmanager_match_date', $_POST))
        update_post_meta($post_id, '_fcmanager_match_date', sanitize_text_field(wp_unslash($_POST['fcmanager_match_date'])));
    if (array_key_exists('fcmanager_match_starttime', $_POST))
        update_post_meta($post_id, '_fcmanager_match_starttime', sanitize_text_field(wp_unslash($_POST['fcmanager_match_starttime'])));
    if (array_key_exists('fcmanager_match_endtime', $_POST))
        update_post_meta($post_id, '_fcmanager_match_endtime', sanitize_text_field(wp_unslash($_POST['fcmanager_match_endtime'])));
    if (array_key_exists('fcmanager_match_team', $_POST))
        update_post_meta($post_id, '_fcmanager_match_team', sanitize_text_field(wp_unslash($_POST['fcmanager_match_team'])));
    if (array_key_exists('fcmanager_match_opponent', $_POST))
        update_post_meta($post_id, '_fcmanager_match_opponent', sanitize_text_field(wp_unslash($_POST['fcmanager_match_opponent'])));
    if (array_key_exists('fcmanager_match_away', $_POST))
        update_post_meta($post_id, '_fcmanager_match_away', intval(wp_unslash($_POST['fcmanager_match_away'])));
    $score_fields = array(
        'fcmanager_match_goals_for' => '_fcmanager_match_goals_for',
        'fcmanager_match_goals_against' => '_fcmanager_match_goals_against',
        'fcmanager_match_goals_for_final' => '_fcmanager_match_goals_for_final',
        'fcmanager_match_goals_against_final' => '_fcmanager_match_goals_against_final',
    );
    foreach ($score_fields as $field => $meta_key) {
        if (FCManager_MatchStatus::allows_scores($status)) {
            if (array_key_exists($field, $_POST))
                update_post_meta($post_id, $meta_key, sanitize_text_field(wp_unslash($_POST[$field])));
        } else {
            delete_post_meta($post_id, $meta_key);
        }
    }
    if (array_key_exists('fcmanager_match_referee', $_POST))
        update_post_meta($post_id, '_fcmanager_match_referee', sanitize_text_field(wp_unslash($_POST['fcmanager_match_referee'])));

    // Update post with new title
    $home_team = fcmanager_get_home_team_name($post_id);
    $away_team = fcmanager_get_away_team_name($post_id);

    $datetime = get_post_meta($post_id, '_fcmanager_match_date', true) . ' ' . get_post_meta($post_id, '_fcmanager_match_starttime', true);
    $title = $datetime . ' ' . $home_team . ' - ' . $away_team;
    $slug = sanitize_title($title);
    $post_update = array(
        'ID'         => $post_id,
        'post_title' => $title,
        'post_name' => $slug,
        'post_parent' => array_key_exists('fcmanager_match_pool', $_POST) ? sanitize_text_field(wp_unslash($_POST['fcmanager_match_pool'])) : null
    );
    remove_action('save_post_fcmanager_match', 'fcmanager_save_match_meta_box');
    wp_update_post($post_update);
}

add_action('save_post_fcmanager_match', 'fcmanager_save_match_meta_box');


function fcmanager_get_home_team_name($post_id)
{
    if (!get_post_meta($post_id, '_fcmanager_match_away', true)) {
        $team = fcmanager_get_team(get_post_meta($post_id, '_fcmanager_match_team', true));
        return $team != null ? $team->post_title : '';
    }
    return get_post_meta($post_id, '_fcmanager_match_opponent', true);
}


function fcmanager_get_away_team_name($post_id)
{
    if (get_post_meta($post_id, '_fcmanager_match_away', true)) {
        $team = fcmanager_get_team(get_post_meta($post_id, '_fcmanager_match_team', true));
        return $team != null ? $team->post_title : '';
    }
    return get_post_meta($post_id, '_fcmanager_match_opponent', true);
}


// Add the custom columns to the match post type:
function fcmanager_set_custom_edit_match_columns($columns)
{
    unset($columns['title']);
    unset($columns['date']);
    $columns['match_datetime'] = __('Date/time', 'football-club-manager');
    $columns['match_home_team'] = __('Home team', 'football-club-manager');
    $columns['match_away_team'] = __('Away team', 'football-club-manager');
    $columns['match_status'] = __('Status', 'football-club-manager');
    $columns['match_result'] = __('Result', 'football-club-manager');

    return $columns;
}

add_filter('manage_fcmanager_match_posts_columns', 'fcmanager_set_custom_edit_match_columns');


// Add the data to the custom columns for the match post type:
function fcmanager_custom_match_column($column, $post_id)
{
    switch ($column) {

        case 'match_datetime':
            echo esc_html(get_post_meta($post_id, '_fcmanager_match_date', true) . ' ' . get_post_meta($post_id, '_fcmanager_match_starttime', true));
            break;

        case 'match_status':
            echo esc_html(FCManager_MatchStatus::__(fcmanager_get_match_status($post_id)));
            break;

        case 'match_home_team':
            echo esc_html(fcmanager_get_home_team_name($post_id));
            break;

        case 'match_away_team':
            echo esc_html(fcmanager_get_away_team_name($post_id));
            break;

        case 'match_result':
            $goals_for = get_post_meta($post_id, '_fcmanager_match_goals_for', true);
            $goals_against = get_post_meta($post_id, '_fcmanager_match_goals_against', true);
            $away = get_post_meta($post_id, '_fcmanager_match_away', true);

            if ($away)
                echo esc_html($goals_against . ' - ' . $goals_for);
            else
                echo esc_html($goals_for . ' - ' . $goals_against);

            $goals_against_final = get_post_meta($post_id, '_fcmanager_match_goals_against_final', true);
            $goals_for_final = get_post_meta($post_id, '_fcmanager_match_goals_for_final', true);

            if ($goals_against_final > 0 || $goals_for_final > 0) {
                if ($goals_against_final > $goals_against || $goals_for_final > $goals_for) {
                    echo esc_html(' (' . $goals_for_final . ' - ' . $goals_against_final . ')');
                }
            }
            break;
    }
}

add_action('manage_fcmanager_match_posts_custom_column', 'fcmanager_custom_match_column', 10, 2);

// Allow filtering matches via REST API
add_filter('rest_fcmanager_match_query', function ($args, $request) {
    $compare = $request->get_param('meta_compare');
    $compare_options = array('eq' => '=', 'neq' => '!=', 'gt' => '>', 'gte' => '>=', 'lt' => '<', 'lte' => '<=');
    if (!array_key_exists($compare, $compare_options))
        $compare = 'eq';

    $type = $request->get_param('meta_type');
    if (!in_array($type, array('NUMERIC', 'CHAR', 'DATE', 'DATETIME', 'DECIMAL', 'SIGNED', 'TIME', 'UNSIGNED')))
        $type = 'NUMERIC';

    $args['meta_query'] = array();
    if ($meta_key = $request->get_param('meta_key')) {
        $args['meta_query'][] = array(
            'key' => $meta_key,
            'value' => $request->get_param('meta_value'),
            'compare' => $compare_options[$compare],
            'type' => $type,
        );
    }

    if ($request->get_param('upcoming') === 'true') {
        $args['meta_query'][] = array(
            'key' => '_fcmanager_match_date',
            'value' => wp_date('Y-m-d'),
            'compare' => '>=',
            'type' => 'DATE',
        );
        $args['meta_query'][] = array(
            'relation' => 'OR',
            [
                'key'     => '_fcmanager_match_status',
                'compare' => 'NOT EXISTS',
            ],
            [
                'key'     => '_fcmanager_match_status',
                'value'   => FCManager_MatchStatus::UNKNOWN,
                'compare' => '=',
            ],
            [
                'key'     => '_fcmanager_match_status',
                'value'   => FCManager_MatchStatus::PLANNED,
                'compare' => '=',
            ],
            [
                'key'     => '_fcmanager_match_status',
                'value'   => FCManager_MatchStatus::CANCELLED,
                'compare' => '=',
            ],
        );
        $args['meta_query'][] = [
            'relation' => 'OR',
            [
                'key'     => '_fcmanager_match_goals_for',
                'compare' => 'NOT EXISTS',
            ],
            [
                'key'     => '_fcmanager_match_goals_for',
                'value'   => '',
                'compare' => '=',
            ],
        ];
    } else if ($request->get_param('results') === 'true') {
        $args['meta_query'][] = array(
            'relation' => 'OR',
            array(
                'key' => '_fcmanager_match_goals_for',
                'compare' => '!=',
                'value' => '',
            ),
            array(
                'key' => '_fcmanager_match_goals_against',
                'compare' => '!=',
                'value' => '',
            ),
            array(
                'key' => '_fcmanager_match_status',
                'value' => FCManager_MatchStatus::STARTED,
                'compare' => '=',
            ),
        );
    }

    if ($request->get_param('awayOnly') === 'true') {
        $args['meta_query'][] = array(
            'key' => '_fcmanager_match_away',
            'value' => '1',
            'compare' => '==',
            'type' => 'NUMERIC',
        );
    } else if ($request->get_param('homeOnly') === 'true') {
        $args['meta_query'][] = array(
            'key' => '_fcmanager_match_away',
            'value' => '0',
            'compare' => '==',
            'type' => 'NUMERIC',
        );
    }

    return $args;
}, 10, 2);

// Order matches by date in REST API
add_filter('rest_fcmanager_match_query', function ($args, $request) {
    if ($request->get_param('results') === 'true') {
        $args['orderby'] = 'date';
        $args['order'] = 'DESC';
        return $args;
    }

    $args['meta_query']['match_date'] = array(
        'key'   => '_fcmanager_match_date',
        'type'  => 'DATE',
    );
    $args['meta_query']['match_starttime'] = array(
        'key'   => '_fcmanager_match_starttime',
        'type'  => 'TIME',
    );

    $args['orderby'] = array(
        'match_date' => 'ASC',
        'match_starttime' => 'ASC',
    );

    return $args;
}, 10, 2);

function fcmanager_get_upcoming_matches($team_id, $limit)
{
    return get_posts([
        'post_type' => 'fcmanager_match',
        'meta_query' => [
            'team' => [
                'key'     => '_fcmanager_match_team',
                'value'   => $team_id,
                'compare' => '=',
                'type'    => 'NUMERIC',
            ],
            'match_date' => [
                'key'     => '_fcmanager_match_date',
                'value'   => wp_date('Y-m-d'),
                'compare' => '>=',
                'type'    => 'DATE',
            ],
            'match_status' => [
                'relation' => 'OR',
                [
                    'key'     => '_fcmanager_match_status',
                    'compare' => 'NOT EXISTS',
                ],
                [
                    'key'     => '_fcmanager_match_status',
                    'value'   => FCManager_MatchStatus::UNKNOWN,
                    'compare' => '=',
                ],
                [
                    'key'     => '_fcmanager_match_status',
                    'value'   => FCManager_MatchStatus::PLANNED,
                    'compare' => '=',
                ],
                [
                    'key'     => '_fcmanager_match_status',
                    'value'   => FCManager_MatchStatus::CANCELLED,
                    'compare' => '=',
                ],
            ],
            'goals_for_missing' =>
            [
                'relation' => 'OR',
                [
                    'key'     => '_fcmanager_match_goals_for',
                    'compare' => 'NOT EXISTS',
                ],
                [
                    'key'     => '_fcmanager_match_goals_for',
                    'value'   => '',
                    'compare' => '=',
                ],
            ],
            'match_starttime' => [
                'key'  => '_fcmanager_match_starttime',
                'type' => 'TIME',
            ],
        ],
        'orderby' => [
            'match_date' => 'ASC',
            'match_starttime' => 'ASC',
        ],
        'posts_per_page' => $limit,
    ]);
}
