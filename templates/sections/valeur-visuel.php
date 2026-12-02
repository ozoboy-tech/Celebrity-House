<?php $valueNumber = sprintf('%02d', $index + 1); ?>
<?php if ($value['icon'] === 'pin'): ?>
  <svg class="values-animation values-animation--terrain" viewBox="0 0 256 144" focusable="false">
    <g class="values-animation__guides" fill="none" stroke="currentColor">
      <path d="M14 91C2 64 39 41 76 44s44-13 72-22c39-13 87-5 97 23 14 40-38 81-98 87-44 4-59-11-87-8-24 2-40-12-46-33Z"/>
      <path d="M29 89c-11-24 19-38 49-35s43-13 73-22 73-5 80 15c10 27-31 66-83 73-38 5-63-13-86-9-17 3-28-6-33-22Z"/>
      <path d="M44 87c-8-15 12-26 34-22 25 4 46-11 75-20 23-7 52-4 58 7 10 19-29 53-63 56-33 3-56-14-80-9-11 2-21-3-24-12Z"/>
      <path d="M64 82c-3-6 7-10 20-8 22 4 49-13 74-19 12-3 27-2 31 4 6 11-23 35-45 36-31 1-51-16-70-10-4 1-8 0-10-3Z"/>
    </g>
    <path class="values-animation__trace" d="M24 107c38 2 52-23 80-21s47 17 65-3c8-9 16-17 29-23"/>
    <path class="values-animation__signal" pathLength="1" d="M24 107c38 2 52-23 80-21s47 17 65-3c8-9 16-17 29-23"/>
    <ellipse class="values-animation__pulse" cx="198" cy="60" rx="19" ry="8"/>
    <path class="values-animation__marker" fill="currentColor" fill-opacity=".13" stroke="currentColor" stroke-width="2" d="M198 53c-5-7-12-14-12-22a12 12 0 1 1 24 0c0 8-7 15-12 22Z"/>
    <circle class="values-animation__light" cx="198" cy="31" r="3.5"/>
    <circle class="values-animation__light" cx="24" cy="107" r="2.5"/>
    <text class="values-animation__number" x="16" y="29"><?= h($valueNumber) ?></text>
  </svg>
<?php elseif ($value['icon'] === 'people'): ?>
  <svg class="values-animation values-animation--dialogue" viewBox="0 0 160 144" focusable="false">
    <g class="values-animation__guides" fill="none" stroke="currentColor">
      <circle cx="80" cy="74" r="47" stroke-dasharray="2 5"/>
      <path d="M17 83h126M80 25v101" stroke-dasharray="2 5"/>
    </g>
    <path class="values-animation__trace" d="M27 99c21 10 33-9 53-14s39-6 54-24"/>
    <path class="values-animation__signal" pathLength="1" d="M27 99c21 10 33-9 53-14s39-6 54-24"/>
    <g class="values-animation__bubble" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
      <path d="M32 47h38a11 11 0 0 1 11 11v17a11 11 0 0 1-11 11H50l-12 9v-9h-6a11 11 0 0 1-11-11V58a11 11 0 0 1 11-11Z"/>
      <path d="M34 61h32m-32 10h21" fill="none"/>
    </g>
    <g class="values-animation__bubble values-animation__bubble--reply" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
      <path d="M90 65h36a11 11 0 0 1 11 11v17a11 11 0 0 1-11 11h-5v9l-12-9H90a11 11 0 0 1-11-11V76a11 11 0 0 1 11-11Z"/>
      <path d="M94 80h29m-29 10h19" fill="none"/>
    </g>
    <circle class="values-animation__pulse" cx="81" cy="79" r="11"/>
    <circle class="values-animation__light" cx="81" cy="79" r="3"/>
    <text class="values-animation__number" x="9" y="31"><?= h($valueNumber) ?></text>
  </svg>
<?php else: ?>
  <svg class="values-animation values-animation--idee" viewBox="0 0 160 144" focusable="false">
    <g class="values-animation__guides" fill="none" stroke="currentColor">
      <circle cx="83" cy="74" r="35"/>
      <circle cx="83" cy="74" r="53" stroke-dasharray="2 5"/>
      <path d="M83 16v22m0 72v22M25 74h22m72 0h22"/>
    </g>
    <circle class="values-animation__orbit" cx="83" cy="74" r="46" fill="none" stroke="currentColor" stroke-width="1.8" stroke-dasharray="13 9 4 10"/>
    <circle class="values-animation__pulse" cx="83" cy="74" r="26"/>
    <path fill="currentColor" fill-opacity=".11" stroke="currentColor" stroke-width="1.8" d="m83 48 26 26-26 26-26-26Z"/>
    <path class="values-animation__trace" d="m72 75 8 8 15-17"/>
    <path class="values-animation__signal" pathLength="1" d="m72 75 8 8 15-17"/>
    <circle class="values-animation__light" cx="83" cy="30" r="2.8"/>
    <circle class="values-animation__light" cx="129" cy="74" r="2.8"/>
    <text class="values-animation__number" x="9" y="31"><?= h($valueNumber) ?></text>
  </svg>
<?php endif; ?>
