import { __ } from "@wordpress/i18n";
import { useSelect } from "@wordpress/data";
import { useDebounce } from "@wordpress/compose";
import { useState, useEffect } from "@wordpress/element";
import { PanelBody, RangeControl } from "@wordpress/components";
import { InspectorControls, useBlockProps } from "@wordpress/block-editor";

export default function Edit({ attributes, setAttributes }) {
	const { numberOfItems } = attributes;

	const [params, setParams] = useState({ numberOfItems });
	const debouncedUpdate = useDebounce((items) => {
		setParams({ numberOfItems: items });
	}, 300);

	useEffect(() => {
		debouncedUpdate(numberOfItems);
	}, [numberOfItems]);

	const teams = useSelect(
		(select) =>
			select("core").getEntityRecords("postType", "fcmanager_team", {
				per_page: -1,
			}),
		[],
	);

	const referees = useSelect(
		(select) =>
			select("core").getEntityRecords("postType", "fcmanager_referee", {
				per_page: -1,
			}),
		[],
	);

	const matches = useSelect(
		(select) =>
			select("core")
				.getEntityRecords("postType", "fcmanager_match", {
					per_page: params.numberOfItems,
					results: true,
				})
				?.map((match) => {
					return {
						id: match.id,
						date: match.meta._fcmanager_match_date ? match.meta._fcmanager_match_date[0] : "",
						starttime: match.meta._fcmanager_match_starttime ? match.meta._fcmanager_match_starttime[0] : "",
						team: match.meta._fcmanager_match_team ? match.meta._fcmanager_match_team[0] : "",
						opponent: match.meta._fcmanager_match_opponent ? match.meta._fcmanager_match_opponent[0] : "",
						away: match.meta._fcmanager_match_away ? match.meta._fcmanager_match_away[0] === "1" : false,
						goals_for: match.meta._fcmanager_match_goals_for ? match.meta._fcmanager_match_goals_for[0] : "",
						goals_against: match.meta._fcmanager_match_goals_against ? match.meta._fcmanager_match_goals_against[0] : "",
						referee: match.meta._fcmanager_match_referee ? match.meta._fcmanager_match_referee[0] : "",
						status: match.meta._fcmanager_match_status ? match.meta._fcmanager_match_status[0] : "",
						hasScores: (match.meta._fcmanager_match_goals_for !== undefined && match.meta._fcmanager_match_goals_for[0] !== "") ||
							(match.meta._fcmanager_match_goals_against !== undefined && match.meta._fcmanager_match_goals_against[0] !== ""),
					};
				}),
		[params],
	);

	return (
		<>
			<InspectorControls>
				<PanelBody
					title={__("Query", "football-club-manager")}
					initialOpen={true}
				>
					<RangeControl
						label={__("Number of items", "football-club-manager")}
						value={numberOfItems}
						onChange={(newValue) =>
							setAttributes({ numberOfItems: parseInt(newValue) })
						}
						help={__(
							"Select the maximum number of results to show.",
							"football-club-manager",
						)}
					/>
				</PanelBody>
			</InspectorControls>
			<div {...useBlockProps()}>
				<div class="fcmanager-results">
					<h2>{__("Results", "football-club-manager")}</h2>
					{!matches?.length ? (
						<p>{__("No matches found.", "football-club-manager")}</p>
					) : (
						<table class="fcmanager-matches fcmanager-matches-results">
							<thead>
								<tr>
									<th colspan="2">{__("Date/time", "football-club-manager")}</th>
									<th colspan="5">{__("Match", "football-club-manager")}</th>
									<th>{__("Referee", "football-club-manager")}</th>
								</tr>
							</thead>
							<tbody>
								{matches
									?.filter((match) => teams?.find((t) => t.id == match.team))
									.map((match) => (
										<tr
											key={match.id}
											className={
												match.status === "started" && match.hasScores
													? "fcmanager-match-started-with-scores"
													: ""
											}
										>
											<td class="fcmanager-match-date">{match.date}</td>
											<td class="fcmanager-match-time">{match.starttime}</td>
											<td class="fcmanager-match-hometeam">
												{match.away
													? match.opponent
													: teams?.find((t) => t.id == match.team)?.title}
											</td>
											<td class="fcmanager-match-homescore">
												{match.away ? match.goals_against : match.goals_for}
											</td>
											<td class="fcmanager-match-separator">-</td>
											<td class="fcmanager-match-awayscore">
												{match.away ? match.goals_for : match.goals_against}
											</td>
											<td class="fcmanager-match-awayteam">
												{match.away
													? teams?.find((t) => t.id == match.team)?.title
													: match.opponent}
											</td>
											<td class="fcmanager-match-referee">
												{referees?.find(
													(r) => r.id == match.referee,
												)?.title || ""}
											</td>
										</tr>
									))}
							</tbody>
						</table>
					)}
				</div>
			</div>
		</>
	);
}
