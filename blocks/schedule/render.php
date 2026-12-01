<?php

if (! defined('ABSPATH')) {
    exit;
}

function fcmanager_render_schedule_block($attributes, $content)
{
    $teams = fcmanager_get_teams();
    $referees = fcmanager_get_referees();

    $numberOfItems = isset($attributes['numberOfItems']) && $attributes['numberOfItems'] > 0
        ? intval($attributes['numberOfItems'])
        : 20;

    $numberOfDays = isset($attributes['numberOfDays']) && $attributes['numberOfDays'] > 0
        ? intval($attributes['numberOfDays'])
        : 14;

    $meta_query = [
        [
            'date_min' => [
                'key' => '_fcmanager_match_date',
                'value' => wp_date('Y-m-d'),
                'compare' => '>=',
                'type' => 'DATE',
            ],
            'date_max' => [
                'key' => '_fcmanager_match_date',
                'value' => wp_date('Y-m-d', strtotime("+{$numberOfDays} days")),
                'compare' => '<',
                'type' => 'DATE',
            ],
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
            'match_starttime' => [
                'key'  => '_fcmanager_match_starttime',
                'type' => 'TIME',
            ],
        ]
    ];

    if (array_key_exists('homeAwayMatches', $attributes) && in_array($attributes['homeAwayMatches'], ['home', 'away'])) {
        $meta_query[0]['away_game'] = [
            'key' => '_fcmanager_match_away',
            'value' => intval($attributes['homeAwayMatches'] == 'away'),
            'compare' => '==',
            'type' => 'NUMERIC',
        ];
    }

    $matches = get_posts([
        'post_type' => 'fcmanager_match',
        'meta_query' => $meta_query,
        'orderby' => [
            'date_min'   => 'ASC',
            'match_starttime' => 'ASC',
        ],
        'numberposts' => $numberOfItems
    ]);

    ob_start();
?>
    <div class="fcmanager-schedule">
        <h2><?php esc_html_e("Upcoming matches", "football-club-manager") ?></h2>
        <?php if ($matches): ?>
            <table class="fcmanager-matches fcmanager-matches-schedule">
                <thead>
                    <tr>
                        <th colspan="2"><?php esc_html_e("Date/time", "football-club-manager") ?></th>
                        <th colspan="3"><?php esc_html_e("Match", "football-club-manager") ?></th>
                        <th><?php esc_html_e("Referee", "football-club-manager") ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($matches as $match): ?>
                        <?php
                        $away = get_post_meta($match->ID, '_fcmanager_match_away', true);
                        $opponent = get_post_meta($match->ID, '_fcmanager_match_opponent', true);
                        $is_cancelled = fcmanager_get_match_status($match->ID) === FCManager_MatchStatus::CANCELLED;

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
                        <tr class="<?php echo $is_cancelled ? 'fcmanager-match-cancelled' : ''; ?>">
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
                            <td class="fcmanager-match-separator">-</td>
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
    'render_callback' => 'fcmanager_render_schedule_block',
]);
