<?php echo text_output($title, 'h1', 'page-head');?>

<p>Choose your three levels and where the image should appear on the front page. The image comes from <a href="https://rpgrating.com" target="_blank" rel="noopener">rpgrating.com</a>. Nothing shows until all three levels are chosen.</p>

<br>

<style type="text/css">
	.rpg-rating-form select {
		display: block;
		width: 100%;
		max-width: 46em;
		box-sizing: border-box;
		margin-top: 4px;
		padding-top: 6px;
		padding-bottom: 6px;
		padding-left: 8px;
		background-color: var(--surface, transparent) !important;
		color: var(--text, inherit) !important;
		border: 1px solid var(--border, #888888);
	}
	.rpg-rating-form select:focus {
		border-color: var(--accent, #2563eb);
	}
	.rpg-rating-form select option {
		background-color: var(--surface, #ffffff);
		color: var(--text, #333333);
	}
	.rpg-rating-form,
	.rpg-rating-form select {
		max-width: 60em;
	}
	.rpg-grid {
		display: grid;
		grid-template-columns: 7.5em 1fr 1fr 1fr;
		max-width: 60em;
		margin: 14px 0 18px 0;
	}
	.rpg-grid-head {
		font-weight: bold;
		padding: 8px 12px;
	}
	.rpg-grid-level {
		grid-column: 1;
		align-self: center;
		font-weight: bold;
		padding-right: 8px;
	}
	.rpg-grid label.rpg-cell {
		display: flex;
		align-items: center;
		gap: 10px;
		margin: 0;
		padding: 10px 12px;
		line-height: 1.4;
		cursor: pointer;
	}
	.rpg-grid label.rpg-cell-0 { background: #00cc8f; color: #000000; }
	.rpg-grid label.rpg-cell-1 { background: #d6bb07; color: #000000; }
	.rpg-grid label.rpg-cell-2 { background: #fa5400; color: #ffffff; }
	.rpg-grid label.rpg-cell-3 { background: #f8380f; color: #ffffff; }
	.rpg-grid label.rpg-cell input[type="radio"] {
		-webkit-appearance: none;
		-moz-appearance: none;
		appearance: none;
		flex: 0 0 auto;
		width: 20px;
		height: 20px;
		margin: 0;
		padding: 0;
		border: 3px solid currentColor !important;
		border-radius: 50%;
		background: transparent none;
		box-shadow: none;
		cursor: pointer;
	}
	.rpg-grid label.rpg-cell-0 input[type="radio"],
	.rpg-grid label.rpg-cell-1 input[type="radio"] { color: #000000 !important; }
	.rpg-grid label.rpg-cell-2 input[type="radio"],
	.rpg-grid label.rpg-cell-3 input[type="radio"] { color: #ffffff !important; }
	.rpg-grid label.rpg-cell input[type="radio"]:checked {
		background: currentColor none !important;
		box-shadow: inset 0 0 0 3px #ffffff;
	}
	.rpg-grid label.rpg-cell-0 input[type="radio"]:checked { box-shadow: inset 0 0 0 3px #00cc8f; }
	.rpg-grid label.rpg-cell-1 input[type="radio"]:checked { box-shadow: inset 0 0 0 3px #d6bb07; }
	.rpg-grid label.rpg-cell-2 input[type="radio"]:checked { box-shadow: inset 0 0 0 3px #fa5400; }
	.rpg-grid label.rpg-cell-3 input[type="radio"]:checked { box-shadow: inset 0 0 0 3px #f8380f; }
	.rpg-grid label.rpg-cell input[type="radio"]:focus-visible {
		outline: 2px solid currentColor;
		outline-offset: 2px;
	}
	.rpg-cell-short {
		display: none;
	}
	@media (max-width: 700px) {
		.rpg-grid {
			display: block;
		}
		.rpg-grid-level,
		.rpg-grid-corner {
			display: none;
		}
		.rpg-grid-head {
			padding: 14px 0 6px 0;
		}
		.rpg-cell-short {
			display: inline;
			font-weight: bold;
		}
	}
</style>

<div class="rpg-rating-form">
<?php echo form_open('extensions/rpg_rating/Manage/index/');?>
	<p>
		<label>
			<input type="checkbox" name="enabled" value="1"<?php echo $settings['enabled'] ? ' checked' : '';?>>
			<strong>Show the rating on the front page</strong>
		</label>
	</p>

	<?php $levelNames = ['0' => 'None', '1' => 'Low', '2' => 'Moderate', '3' => 'High'];?>
	<div class="rpg-grid">
		<div class="rpg-grid-corner" style="grid-column:1;grid-row:1;"></div>
		<?php foreach ($levelNames as $level => $levelName): ?>
			<div class="rpg-grid-level" style="grid-row:<?php echo $level + 2;?>;"><?php echo $level.' - '.$levelName;?></div>
		<?php endforeach;?>

		<?php $column = 2;?>
		<?php foreach (['language' => 'Language', 'sex' => 'Sex', 'violence' => 'Violence'] as $key => $name): ?>
			<div class="rpg-grid-head" style="grid-column:<?php echo $column;?>;grid-row:1;"><?php echo $name;?></div>
			<?php foreach (Rpg_rating_ext::$levels[$key] as $level => $description): ?>
				<label class="rpg-cell rpg-cell-<?php echo $level;?>" style="grid-column:<?php echo $column;?>;grid-row:<?php echo $level + 2;?>;">
					<input type="radio" name="<?php echo $key;?>" value="<?php echo $level;?>"<?php echo ((string) $level === $settings[$key]) ? ' checked' : '';?>>
					<span><span class="rpg-cell-short"><?php echo $level.' - '.$levelNames[$level].': ';?></span><?php echo $description;?></span>
				</label>
			<?php endforeach;?>
			<?php $column++;?>
		<?php endforeach;?>
	</div>

	<p>
		<kbd>Position</kbd>
		<select name="position">
			<?php foreach (Rpg_rating_ext::$positions as $value => $name): ?>
				<option value="<?php echo $value;?>"<?php echo ($value === $settings['position']) ? ' selected' : '';?>><?php echo $name;?></option>
			<?php endforeach;?>
		</select>
	</p>

	<p class="fontSmall gray">For Custom, type <code>{rpg_rating}</code> where you want the image, either in your welcome message (Messages &amp; Titles) or in your skin's front page file. If the chosen position can't be found, the image goes after the welcome message.</p>

	<p>
		<kbd>Alignment</kbd>
		<select name="align">
			<?php foreach (Rpg_rating_ext::$aligns as $value => $name): ?>
				<option value="<?php echo $value;?>"<?php echo ($value === $settings['align']) ? ' selected' : '';?>><?php echo $name;?></option>
			<?php endforeach;?>
		</select>
	</p>

	<br>

	<button name="action" type="submit" class="button-main" value="save"><span>Save Settings</span></button>
<?php echo form_close();?>

</div>

<br>
<?php echo text_output('Preview', 'h3', 'page-subhead');?>
<p class="fontSmall gray">Changes as you choose. Press Save Settings to put it on the front page.</p>
<p id="rpg-rating-empty">Choose all three levels to see the image.</p>
<p id="rpg-rating-preview" style="display:none;">
	<img id="rpg-rating-preview-image" alt="" style="display:inline-block;max-width:100%;height:auto;float:none;">
</p>

<script type="text/javascript">
(function () {
	var form = document.querySelector('.rpg-rating-form form');
	var empty = document.getElementById('rpg-rating-empty');
	var preview = document.getElementById('rpg-rating-preview');
	var image = document.getElementById('rpg-rating-preview-image');

	function update() {
		var language = form.elements['language'].value;
		var sex = form.elements['sex'].value;
		var violence = form.elements['violence'].value;
		var ready = language !== '' && sex !== '' && violence !== '';

		empty.style.display = ready ? 'none' : 'block';
		preview.style.display = ready ? 'block' : 'none';
		preview.style.textAlign = form.elements['align'].value;

		if (ready) {
			image.src = 'https://rpgrating.com/ratings/' + language + sex + violence + '.png';
			image.alt = 'RPG Rating: Language ' + language + ', Sex ' + sex + ', Violence ' + violence;
		}
	}

	form.addEventListener('change', update);
	update();
})();
</script>
