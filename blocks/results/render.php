<?php

if (! defined('ABSPATH')) {
    exit;
}

function fcmanager_render_results_block($attributes, $content)
{
    $teams = fcmanager_get_teams();
    $referees = fcmanager_get_referees();

    $numberOfItems = isset($attributes['numberOfItems']) && $attributes['numberOfItems'] > 0
        ? intval($attributes['numberOfItems'])
        : 20;

    $numberOfDays = isset($attributes['numberOfDays']) && $attributes['numberOfDays'] > 0
        ? intval($attributes['numberOfDays'])
        : 14;

    $matches = get_posts([
        'post_type' => 'fcmanager_match',
        'meta_query' => [
            'date_max' => [
                'key' => '_fcmanager_match_date',
                'value' => wp_date('Y-m-d'),
                'compare' => '<=',
                'type' => 'DATE',
            ],
            'date_min' => [
                'key' => '_fcmanager_match_date',
                'value' => wp_date('Y-m-d', strtotime("-{$numberOfDays} days")),
                'compare' => '>',
                'type' => 'DATE',
            ],
            'has_result_or_started' => [
                'relation' => 'OR',
                [
                    'key'     => '_fcmanager_match_goals_for',
                    'value'   => '',
                    'compare' => '!=',
                ],
                [
                    'key'     => '_fcmanager_match_goals_against',
                    'value'   => '',
                    'compare' => '!=',
                ],
                [
                    'key'     => '_fcmanager_match_status',
                    'value'   => FCManager_MatchStatus::STARTED,
                    'compare' => '=',
                ],
            ],
            'match_starttime' => [
                'key'  => '_fcmanager_match_starttime',
                'type' => 'TIME',
            ],
        ],
        'orderby' => [
            'date_max'   => 'DESC',
            'match_starttime' => 'DESC',
        ],
        'numberposts' => $numberOfItems
    ]);

    ob_start();
?>
    <div class="fcmanager-results">
        <h2><?php esc_html_e("Results", "football-club-manager") ?></h2>
        <?php if ($matches): ?>
            <table class="fcmanager-matches fcmanager-matches-results">
                <thead>
                    <tr>
                        <th colspan="2"><?php esc_html_e("Date/time", "football-club-manager") ?></th>
                        <th colspan="5"><?php esc_html_e("Match", "football-club-manager") ?></th>
                        <th><?php esc_html_e("Referee", "football-club-manager") ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($matches as $match): ?>
                        <?php
                        $away = get_post_meta($match->ID, '_fcmanager_match_away', true);
                        $opponent = get_post_meta($match->ID, '_fcmanager_match_opponent', true);
                        $goals_for = get_post_meta($match->ID, '_fcmanager_match_goals_for', true);
                        $goals_against = get_post_meta($match->ID, '_fcmanager_match_goals_against', true);
                        $is_started_with_scores = fcmanager_get_match_status($match->ID) === FCManager_MatchStatus::STARTED
                            && ($goals_for !== '' || $goals_against !== '');
                        $team_obj = array_find($teams, function ($team) use ($match) {
                            return $team->ID == get_post_meta($match->ID, '_fcmanager_match_team', true);
                        });
                        if (!$team_obj) continue;
                        $team_name = $team_obj->post_title;

                        $referee_obj = array_find($referees, function ($referee) use ($match) {
                            return $referee->ID == get_post_meta($match->ID, '_fcmanager_match_referee', true);
                        });
                        $referee_name = $referee_obj ? $referee_obj->post_title : '';
                        ?>
                        <tr class="<?php echo $is_started_with_scores ? 'fcmanager-match-started-with-scores' : ''; ?>">
                            <td class="fcmanager-match-date">
                                <?php echo esc_html(get_post_meta($match->ID, '_fcmanager_match_date', true)); ?>
                            </td>
                            <td class="fcmanager-match-time">
                                <?php echo esc_html(get_post_meta($match->ID, '_fcmanager_match_starttime', true)); ?>
                            </td>
                            <td class="fcmanager-match-hometeam" title="<?php echo $away ? esc_attr($opponent) : esc_attr($team_name); ?>">
                                <?php
                                echo $away ? esc_html($opponent) : esc_html($team_name);
                                ?>
                            </td>
                            <td class="fcmanager-match-homescore">
                                <?php
                                echo $away ? esc_html($goals_against) : esc_html($goals_for);
                                ?>
                            </td>
                            <td class="fcmanager-match-separator">-</td>
                            <td class="fcmanager-match-awayscore">
                                <?php
                                echo $away ? esc_html($goals_for) : esc_html($goals_against);
                                ?>
                            </td>
                            <td class="fcmanager-match-awayteam" title="<?php echo $away ? esc_attr($team_name) : esc_attr($opponent); ?>">
                                <?php
                                echo $away ? esc_html($team_name) : esc_html($opponent);
                                ?>
                            </td>
                            <td class="fcmanager-match-referee">
                                <?php echo esc_html($referee_name); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p><?php esc_html_e('No matches found.', 'football-club-manager'); ?></p>
        <?php endif; ?>
    </div>
<?php
    return ob_get_clean();
}

register_block_type(__DIR__, [
    'render_callback' => 'fcmanager_render_results_block',
]);
