<?php
$Bengkel = $Bengkel ?? [];
$Wilayah = $Wilayah ?? [];
$stats   = $stats ?? [
    'total_bengkel' => count($Bengkel),
    'total_motor'   => 0,
    'total_mobil'   => 0,
    'total_wilayah' => count($Wilayah),
];

$rawCenter = explode(',', (string) ($web['coordinat_wilayah'] ?? '-7.2539, 109.0117'));
$initLat   = isset($rawCenter[0]) && is_numeric(trim($rawCenter[0])) ? (float) trim($rawCenter[0]) : -7.2539;
$initLng   = isset($rawCenter[1]) && is_numeric(trim($rawCenter[1])) ? (float) trim($rawCenter[1]) : 109.0117;
$initZoom  = isset($web['zoom_view']) && is_numeric($web['zoom_view']) ? (int) $web['zoom_view'] : 13;
?>

<style>
  .gis-workbench {
    display: grid;
    grid-template-columns: 410px minmax(0, 1fr);
    height: calc(100dvh - var(--header-h));
    min-height: 540px;
    background: var(--paper);
  }

  /* Left Directory & Filter Rail */
  .gis-sidebar {
    background: var(--surface);
    border-right: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    min-height: 0;
    z-index: 20;
  }

  .gis-filter-deck {
    padding: 16px 18px 14px;
    background: var(--surface-subtle);
    border-bottom: 1px solid var(--border);
    flex-shrink: 0;
  }

  .gis-deck-header {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 12px;
  }

  .gis-deck-title {
    margin: 0;
    font-size: 1rem;
    font-weight: 700;
    letter-spacing: -0.015em;
    color: var(--ink);
  }

  .gis-deck-caption {
    font-size: 0.76rem;
    color: var(--ink-muted);
    font-family: var(--font-mono);
    font-variant-numeric: tabular-nums;
  }

  /* Search Input */
  .gis-search-box {
    position: relative;
    display: flex;
    align-items: center;
    margin-bottom: 10px;
  }

  .gis-search-box .search-icon {
    position: absolute;
    left: 11px;
    color: var(--ink-muted);
    font-size: 0.84rem;
    pointer-events: none;
  }

  .gis-search-input {
    width: 100%;
    height: 38px;
    padding: 0 36px 0 34px;
    border: 1px solid var(--border-strong);
    border-radius: 6px;
    background: var(--surface);
    font-size: 0.86rem;
    color: var(--ink);
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }

  .gis-search-input::placeholder {
    color: var(--ink-muted);
  }

  .gis-search-input:focus {
    outline: none;
    border-color: var(--navy);
    box-shadow: 0 0 0 3px rgba(23, 55, 83, 0.12);
  }

  .gis-search-kbd {
    position: absolute;
    right: 9px;
    padding: 1px 6px;
    border: 1px solid var(--border);
    border-radius: 4px;
    background: var(--surface-subtle);
    font-family: var(--font-mono);
    font-size: 0.7rem;
    color: var(--ink-muted);
    pointer-events: none;
  }

  .gis-search-clear {
    position: absolute;
    right: 6px;
    width: 26px;
    height: 26px;
    border: none;
    border-radius: 4px;
    background: transparent;
    color: var(--ink-muted);
    cursor: pointer;
    display: none;
    align-items: center;
    justify-content: center;
  }

  .gis-search-clear:hover {
    background: var(--surface-hover);
    color: var(--ink);
  }

  /* Category Segmented Control */
  .gis-cat-tabs {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 6px;
    margin-bottom: 10px;
  }

  .gis-cat-btn {
    height: 35px;
    padding: 0 8px;
    border: 1px solid var(--border);
    border-radius: 6px;
    background: var(--surface);
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--ink-secondary);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    transition: border-color 0.15s ease, background-color 0.15s ease, color 0.15s ease;
  }

  .gis-cat-btn:hover {
    background: var(--surface-hover);
    color: var(--ink);
  }

  .gis-cat-btn .cat-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
  }

  .gis-cat-btn .cat-count {
    font-family: var(--font-mono);
    font-size: 0.72rem;
    font-weight: 500;
    color: var(--ink-muted);
    font-variant-numeric: tabular-nums;
  }

  .gis-cat-btn[aria-pressed="true"] {
    border-color: var(--navy);
    background: var(--navy);
    color: #FFFFFF;
  }

  .gis-cat-btn[aria-pressed="true"] .cat-count {
    color: rgba(255, 255, 255, 0.82);
  }

  .gis-cat-btn[data-cat="motor"][aria-pressed="true"] {
    border-color: var(--cat-motor);
    background: var(--cat-motor);
  }

  .gis-cat-btn[data-cat="mobil"][aria-pressed="true"] {
    border-color: var(--cat-mobil);
    background: var(--cat-mobil);
  }

  /* Wilayah + Nearby Controls Row */
  .gis-subfilter-row {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto;
    gap: 8px;
  }

  .gis-select {
    height: 36px;
    padding: 0 28px 0 10px;
    border: 1px solid var(--border-strong);
    border-radius: 6px;
    background-color: var(--surface);
    font-size: 0.82rem;
    font-weight: 500;
    color: var(--ink);
    cursor: pointer;
    min-width: 0;
  }

  .gis-select:focus {
    outline: none;
    border-color: var(--navy);
    box-shadow: 0 0 0 3px rgba(23, 55, 83, 0.12);
  }

  .gis-nearby-trigger {
    height: 36px;
    padding: 0 11px;
    border: 1px solid var(--border-strong);
    border-radius: 6px;
    background: var(--surface);
    color: var(--navy);
    font-size: 0.8rem;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
    transition: background-color 0.15s ease, border-color 0.15s ease;
  }

  .gis-nearby-trigger:hover {
    background: var(--navy-tint);
    border-color: var(--navy);
  }

  .gis-nearby-trigger.is-active {
    background: var(--navy);
    border-color: var(--navy);
    color: #FFFFFF;
  }

  /* Active Results Summary Bar */
  .gis-results-bar {
    padding: 8px 18px;
    border-bottom: 1px solid var(--border);
    background: var(--surface);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    font-size: 0.78rem;
    color: var(--ink-secondary);
    flex-shrink: 0;
  }

  .gis-results-bar strong {
    color: var(--ink);
    font-family: var(--font-mono);
    font-variant-numeric: tabular-nums;
  }

  .gis-reset-link {
    border: none;
    background: none;
    padding: 2px 6px;
    border-radius: 4px;
    color: var(--cat-motor);
    font-size: 0.76rem;
    font-weight: 600;
    cursor: pointer;
    display: none;
  }

  .gis-reset-link:hover {
    background: var(--cat-motor-bg);
  }

  /* Scrollable Workshop Cards */
  .gis-directory-list {
    flex: 1;
    overflow-y: auto;
    padding: 12px 14px 18px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    background: var(--paper);
  }

  .gis-directory-list::-webkit-scrollbar {
    width: 7px;
  }

  .gis-directory-list::-webkit-scrollbar-thumb {
    background: #CBC8BC;
    border-radius: 4px;
  }

  .workshop-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-left: 3px solid transparent;
    border-radius: 7px;
    padding: 12px;
    cursor: pointer;
    transition: border-color 0.15s ease, background-color 0.15s ease;
  }

  .workshop-card:hover {
    border-color: var(--border-strong);
    background: #FDFDFB;
  }

  .workshop-card.is-selected {
    border-color: var(--navy);
    border-left-color: var(--navy);
    background: #FBFDFF;
  }

  .workshop-card[data-jenis="motor"].is-selected {
    border-color: #E29D9D;
    border-left-color: var(--cat-motor);
  }

  .workshop-card[data-jenis="mobil"].is-selected {
    border-color: #9BBBF4;
    border-left-color: var(--cat-mobil);
  }

  .wc-top {
    display: flex;
    gap: 11px;
    align-items: flex-start;
  }

  .wc-thumb {
    width: 64px;
    height: 64px;
    border-radius: 6px;
    overflow: hidden;
    background: var(--surface-subtle);
    border: 1px solid var(--border);
    flex-shrink: 0;
    display: grid;
    place-items: center;
    color: var(--ink-muted);
  }

  .wc-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }

  .wc-body {
    flex: 1;
    min-width: 0;
  }

  .wc-badges {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 5px;
    margin-bottom: 4px;
  }

  .wc-tag {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 1px 7px;
    border-radius: 4px;
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.03em;
    text-transform: uppercase;
  }

  .wc-tag.is-motor {
    background: var(--cat-motor-bg);
    color: var(--cat-motor);
    border: 1px solid var(--cat-motor-border);
  }

  .wc-tag.is-mobil {
    background: var(--cat-mobil-bg);
    color: var(--cat-mobil);
    border: 1px solid var(--cat-mobil-border);
  }

  .wc-status {
    display: inline-flex;
    align-items: center;
    padding: 1px 6px;
    border-radius: 4px;
    font-size: 0.68rem;
    font-weight: 600;
  }

  .wc-status.is-open {
    background: var(--status-open-bg);
    color: var(--status-open);
  }

  .wc-status.is-closed {
    background: var(--status-closed-bg);
    color: var(--status-closed);
  }

  .wc-dist {
    margin-left: auto;
    font-family: var(--font-mono);
    font-size: 0.72rem;
    font-weight: 600;
    color: var(--navy);
    background: var(--navy-tint);
    padding: 1px 6px;
    border-radius: 4px;
    font-variant-numeric: tabular-nums;
  }

  .wc-title {
    margin: 0 0 3px;
    font-size: 0.91rem;
    font-weight: 700;
    line-height: 1.3;
    color: var(--ink);
  }

  .wc-addr {
    margin: 0;
    font-size: 0.79rem;
    color: var(--ink-secondary);
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .wc-footer {
    margin-top: 9px;
    padding-top: 8px;
    border-top: 1px dashed var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    font-size: 0.74rem;
    color: var(--ink-muted);
  }

  .wc-meta {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
    font-family: var(--font-mono);
    font-size: 0.72rem;
    font-variant-numeric: tabular-nums;
  }

  .wc-meta span {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .wc-actions {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
  }

  .wc-action-link {
    padding: 3px 8px;
    border-radius: 4px;
    border: 1px solid var(--border);
    background: var(--surface-subtle);
    font-size: 0.72rem;
    font-weight: 600;
    color: var(--ink-secondary);
    transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
  }

  .wc-action-link:hover {
    background: var(--navy);
    border-color: var(--navy);
    color: #FFFFFF;
  }

  /* Empty State */
  .gis-empty-state {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 7px;
    padding: 28px 18px;
    text-align: center;
    color: var(--ink-secondary);
  }

  .gis-empty-state h3 {
    margin: 8px 0 4px;
    font-size: 0.92rem;
    color: var(--ink);
  }

  .gis-empty-state p {
    margin: 0 0 14px;
    font-size: 0.81rem;
    color: var(--ink-muted);
  }

  .gis-empty-btn {
    padding: 7px 13px;
    border-radius: 6px;
    border: 1px solid var(--navy);
    background: var(--navy);
    color: #FFFFFF;
    font-size: 0.8rem;
    font-weight: 600;
    cursor: pointer;
  }

  /* Right Map Stage */
  .gis-map-stage {
    position: relative;
    min-width: 0;
    min-height: 0;
    background: #E5E3DC;
  }

  #gisMap {
    width: 100%;
    height: 100%;
    z-index: 1;
  }

  /* Map Floating Controls */
  .gis-map-controls-top {
    position: absolute;
    top: 12px;
    left: 56px;
    z-index: 800;
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    pointer-events: none;
  }

  .gis-map-btn {
    pointer-events: auto;
    height: 34px;
    padding: 0 11px;
    border: 1px solid var(--border-strong);
    border-radius: 6px;
    background: rgba(255, 255, 255, 0.96);
    color: var(--ink);
    font-size: 0.78rem;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
    transition: background-color 0.15s ease;
  }

  .gis-map-btn:hover {
    background: #FFFFFF;
    border-color: var(--navy);
    color: var(--navy);
  }

  /* Bottom-left Legend & Coordinate Bar */
  .gis-map-legend {
    position: absolute;
    left: 12px;
    bottom: 24px;
    z-index: 800;
    background: rgba(255, 255, 255, 0.96);
    border: 1px solid var(--border-strong);
    border-radius: 7px;
    padding: 10px 12px;
    min-width: 215px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    font-size: 0.76rem;
  }

  .gis-legend-title {
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--ink-muted);
    margin-bottom: 7px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .gis-legend-row {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 3px 0;
    color: var(--ink-secondary);
    font-weight: 500;
  }

  .gis-legend-pin {
    width: 18px;
    height: 18px;
    object-fit: contain;
    flex-shrink: 0;
  }

  .gis-legend-swatch {
    width: 16px;
    height: 12px;
    border-radius: 3px;
    border: 1.5px dashed var(--navy);
    background: rgba(23, 55, 83, 0.12);
    flex-shrink: 0;
  }

  .gis-legend-toggle {
    margin-top: 6px;
    padding-top: 6px;
    border-top: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: 7px;
    cursor: pointer;
    user-select: none;
    color: var(--ink);
    font-weight: 500;
  }

  .gis-legend-toggle input {
    margin: 0;
    accent-color: var(--navy);
    cursor: pointer;
  }

  .gis-coord-readout {
    margin-top: 6px;
    padding-top: 6px;
    border-top: 1px solid var(--border);
    font-family: var(--font-mono);
    font-size: 0.69rem;
    color: var(--ink-muted);
    font-variant-numeric: tabular-nums;
  }

  /* Custom Fallback & User Location Pins */
  .gis-svg-pin {
    filter: drop-shadow(0 2px 4px rgba(15, 23, 42, 0.32));
    transition: transform 0.15s ease;
  }

  .leaflet-marker-icon.is-active-marker {
    z-index: 950 !important;
    filter: drop-shadow(0 4px 8px rgba(23, 55, 83, 0.45));
  }

  .gis-user-beacon {
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: #185ADB;
    border: 3px solid #FFFFFF;
    box-shadow: 0 0 0 4px rgba(24, 90, 219, 0.25), 0 2px 5px rgba(0, 0, 0, 0.3);
  }

  /* Leaflet Popup Refinement */
  .leaflet-popup-content-wrapper {
    padding: 0;
    border-radius: 8px;
    border: 1px solid var(--border-strong);
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.16);
    overflow: hidden;
  }

  .leaflet-popup-content {
    margin: 0;
    width: 276px !important;
    font-family: var(--font-sans);
  }

  .leaflet-container a.leaflet-popup-close-button {
    top: 7px;
    right: 7px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: rgba(23, 25, 28, 0.65);
    color: #FFFFFF;
    display: grid;
    place-items: center;
    font-size: 15px;
    padding: 0;
  }

  .leaflet-container a.leaflet-popup-close-button:hover {
    background: rgba(23, 25, 28, 0.9);
    color: #FFFFFF;
  }

  .gp-card {
    background: var(--surface);
    color: var(--ink);
  }

  .gp-photo {
    width: 100%;
    height: 124px;
    object-fit: cover;
    display: block;
    background: var(--surface-subtle);
    border-bottom: 1px solid var(--border);
  }

  .gp-body {
    padding: 12px 14px 13px;
  }

  .gp-badges {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 6px;
  }

  .gp-title {
    margin: 0 0 4px;
    font-size: 0.94rem;
    font-weight: 700;
    line-height: 1.3;
    color: var(--ink);
  }

  .gp-addr {
    margin: 0 0 9px;
    font-size: 0.79rem;
    color: var(--ink-secondary);
    line-height: 1.42;
  }

  .gp-specs {
    border-top: 1px solid var(--border);
    padding-top: 8px;
    display: grid;
    gap: 4px;
    font-size: 0.75rem;
    color: var(--ink-secondary);
  }

  .gp-spec-row {
    display: flex;
    justify-content: space-between;
    gap: 8px;
  }

  .gp-spec-row code {
    font-family: var(--font-mono);
    font-size: 0.72rem;
    color: var(--ink);
    background: none;
    padding: 0;
  }

  .gp-actions {
    margin-top: 10px;
    display: grid;
    grid-template-columns: 1fr auto;
    gap: 6px;
  }

  .gp-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 33px;
    padding: 0 10px;
    border-radius: 5px;
    background: var(--navy);
    color: #FFFFFF !important;
    font-size: 0.77rem;
    font-weight: 600;
  }

  .gp-btn-primary:hover {
    background: var(--navy-hover);
  }

  .gp-btn-copy {
    height: 33px;
    padding: 0 10px;
    border-radius: 5px;
    border: 1px solid var(--border-strong);
    background: var(--surface-subtle);
    color: var(--ink-secondary);
    font-size: 0.75rem;
    font-weight: 600;
    cursor: pointer;
  }

  .gp-btn-copy:hover {
    background: var(--surface-hover);
    color: var(--ink);
  }

  /* Wilayah Tooltip */
  .gis-wilayah-tooltip {
    background: rgba(23, 25, 28, 0.88);
    border: none;
    border-radius: 5px;
    color: #FFFFFF;
    font-family: var(--font-sans);
    font-size: 0.75rem;
    font-weight: 600;
    padding: 4px 8px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
  }

  .gis-wilayah-tooltip::before {
    display: none;
  }

  /* Subtle Toast Notification */
  .gis-toast {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 2000;
    background: var(--ink);
    color: #FFFFFF;
    padding: 9px 14px;
    border-radius: 6px;
    font-size: 0.8rem;
    font-weight: 500;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2);
    opacity: 0;
    transform: translateY(8px);
    pointer-events: none;
    transition: opacity 0.18s ease, transform 0.18s ease;
  }

  .gis-toast.is-visible {
    opacity: 1;
    transform: translateY(0);
  }

  /* Mobile Switcher */
  .gis-mobile-tabs {
    display: none;
  }

  @media (max-width: 920px) {
    .gis-workbench {
      display: flex;
      flex-direction: column;
      height: calc(100dvh - var(--header-h));
    }

    .gis-mobile-tabs {
      display: grid;
      grid-template-columns: 1fr 1fr;
      background: var(--surface);
      border-bottom: 1px solid var(--border);
      padding: 6px 12px;
      gap: 8px;
      flex-shrink: 0;
    }

    .gis-mobile-tab {
      height: 36px;
      border-radius: 6px;
      border: 1px solid var(--border);
      background: var(--surface-subtle);
      font-size: 0.82rem;
      font-weight: 600;
      color: var(--ink-secondary);
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
    }

    .gis-mobile-tab.is-active {
      background: var(--navy);
      border-color: var(--navy);
      color: #FFFFFF;
    }

    .gis-workbench[data-mobile-view="map"] .gis-sidebar {
      display: none;
    }

    .gis-workbench[data-mobile-view="map"] .gis-map-stage {
      flex: 1;
      min-height: 360px;
    }

    .gis-workbench[data-mobile-view="list"] .gis-map-stage {
      display: none;
    }

    .gis-workbench[data-mobile-view="list"] .gis-sidebar {
      flex: 1;
      border-right: none;
    }

    .gis-map-legend {
      bottom: 14px;
      left: 10px;
      padding: 8px 10px;
      min-width: 185px;
    }

    .gis-coord-readout {
      display: none;
    }
  }
</style>

<main class="gis-workbench" id="gisWorkbench" data-mobile-view="map">
  <!-- Mobile View Switcher -->
  <div class="gis-mobile-tabs" role="tablist" aria-label="Mode tampilan seluler">
    <button type="button" class="gis-mobile-tab is-active" id="tabMobileMap" data-target="map">
      <i class="fas fa-map" aria-hidden="true"></i>
      <span>Peta Sebaran</span>
    </button>
    <button type="button" class="gis-mobile-tab" id="tabMobileList" data-target="list">
      <i class="fas fa-list-ul" aria-hidden="true"></i>
      <span>Direktori (<span id="mobileCountBadge"><?= (int) ($stats['total_bengkel'] ?? 0) ?></span>)</span>
    </button>
  </div>

  <!-- Left Directory & Filter Panel -->
  <aside class="gis-sidebar" aria-label="Filter dan daftar direktori bengkel">
    <div class="gis-filter-deck">
      <div class="gis-deck-header">
        <h1 class="gis-deck-title">Direktori Bengkel</h1>
        <span class="gis-deck-caption">Kec. Bumiayu &amp; Sekitarnya</span>
      </div>

      <div class="gis-search-box">
        <i class="fas fa-search search-icon" aria-hidden="true"></i>
        <input
          type="search"
          id="gisSearchInput"
          class="gis-search-input"
          placeholder="Cari nama bengkel, jalan, atau desa..."
          autocomplete="off"
          aria-label="Cari bengkel berdasarkan nama atau alamat"
        >
        <kbd class="gis-search-kbd" id="gisSearchKbd" aria-hidden="true">/</kbd>
        <button type="button" class="gis-search-clear" id="gisSearchClear" aria-label="Hapus pencarian">
          <i class="fas fa-times" aria-hidden="true"></i>
        </button>
      </div>

      <div class="gis-cat-tabs" role="group" aria-label="Filter kategori kendaraan">
        <button type="button" class="gis-cat-btn" data-cat="all" aria-pressed="true">
          <span>Semua</span>
          <span class="cat-count"><?= (int) ($stats['total_bengkel'] ?? 0) ?></span>
        </button>
        <button type="button" class="gis-cat-btn" data-cat="motor" aria-pressed="false">
          <span class="cat-dot" style="background: var(--cat-motor);" aria-hidden="true"></span>
          <span>Motor</span>
          <span class="cat-count"><?= (int) ($stats['total_motor'] ?? 0) ?></span>
        </button>
        <button type="button" class="gis-cat-btn" data-cat="mobil" aria-pressed="false">
          <span class="cat-dot" style="background: var(--cat-mobil);" aria-hidden="true"></span>
          <span>Mobil</span>
          <span class="cat-count"><?= (int) ($stats['total_mobil'] ?? 0) ?></span>
        </button>
      </div>

      <div class="gis-subfilter-row">
        <select id="gisWilayahSelect" class="gis-select" aria-label="Filter batas wilayah kecamatan">
          <option value="">Semua Wilayah (<?= count($Wilayah) ?> Kecamatan)</option>
          <?php foreach ($Wilayah as $w): ?>
            <option value="<?= (int) $w['id_wilayah'] ?>">
              <?= esc($w['nama_wilayah']) ?> (<?= (int) $w['jumlah_bengkel'] ?>)
            </option>
          <?php endforeach; ?>
        </select>

        <button type="button" class="gis-nearby-trigger" id="gisNearbyBtn" title="Urutkan dari lokasi GPS Anda">
          <i class="fas fa-location-arrow" aria-hidden="true"></i>
          <span>Terdekat</span>
        </button>
      </div>
    </div>

    <div class="gis-results-bar">
      <span id="gisResultsSummary">
        Menampilkan <strong id="gisVisibleCount"><?= count($Bengkel) ?></strong> dari <strong><?= count($Bengkel) ?></strong> titik bengkel
      </span>
      <button type="button" class="gis-reset-link" id="gisResetBtn">Reset filter</button>
    </div>

    <div class="gis-directory-list" id="gisDirectoryList" role="list"></div>
  </aside>

  <!-- Right Interactive Map Canvas -->
  <section class="gis-map-stage" aria-label="Peta interaktif persebaran bengkel">
    <div id="gisMap"></div>

    <div class="gis-map-controls-top">
      <button type="button" class="gis-map-btn" id="btnFitMarkers" title="Fokuskan peta ke seluruh titik bengkel">
        <i class="fas fa-compress-arrows-alt" aria-hidden="true"></i>
        <span>Fokus Titik Bengkel</span>
      </button>
      <button type="button" class="gis-map-btn" id="btnFitWilayah" title="Lihat cakupan seluruh batas kecamatan">
        <i class="fas fa-draw-polygon" aria-hidden="true"></i>
        <span>Cakupan 5 Kecamatan</span>
      </button>
    </div>

    <div class="gis-map-legend" aria-label="Legenda peta">
      <div class="gis-legend-title">
        <span>Legenda Peta</span>
        <span>WIB</span>
      </div>
      <div class="gis-legend-row">
        <img src="<?= esc(rtrim(base_url('marker'), '/') . '/motor.png') ?>" alt="" class="gis-legend-pin" onerror="this.style.display='none'">
        <span>Bengkel Sepeda Motor (<?= (int) ($stats['total_motor'] ?? 0) ?>)</span>
      </div>
      <div class="gis-legend-row">
        <img src="<?= esc(rtrim(base_url('marker'), '/') . '/mobil.png') ?>" alt="" class="gis-legend-pin" onerror="this.style.display='none'">
        <span>Bengkel Mobil &amp; AC (<?= (int) ($stats['total_mobil'] ?? 0) ?>)</span>
      </div>
      <label class="gis-legend-toggle" for="toggleWilayahLayer">
        <input type="checkbox" id="toggleWilayahLayer" checked>
        <span class="gis-legend-swatch" aria-hidden="true"></span>
        <span>Batas Wilayah Kecamatan</span>
      </label>
      <div class="gis-coord-readout" id="gisCoordReadout">
        LAT <?= number_format($initLat, 5) ?> · LNG <?= number_format($initLng, 5) ?>
      </div>
    </div>
  </section>
</main>

<div class="gis-toast" id="gisToast" role="status" aria-live="polite"></div>

<script>
(function () {
  'use strict';

  const BENGKEL_DATA = <?= json_encode($Bengkel, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
  const WILAYAH_DATA = <?= json_encode($Wilayah, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
  const INIT_CENTER  = [<?= json_encode($initLat) ?>, <?= json_encode($initLng) ?>];
  const INIT_ZOOM    = <?= json_encode($initZoom) ?>;
  const NEARBY_API   = <?= json_encode(base_url('api/bengkel/terdekat')) ?>;

  function escHtml(val) {
    return String(val ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function showToast(msg) {
    const el = document.getElementById('gisToast');
    if (!el) return;
    el.textContent = msg;
    el.classList.add('is-visible');
    clearTimeout(showToast._t);
    showToast._t = setTimeout(function () {
      el.classList.remove('is-visible');
    }, 2400);
  }

  // Hitung jam WIB saat ini untuk status Buka/Tutup
  function getCurrentWibHour() {
    try {
      const parts = new Intl.DateTimeFormat('en-GB', {
        timeZone: 'Asia/Jakarta',
        hour: '2-digit',
        minute: '2-digit',
        hour12: false
      }).formatToParts(new Date());
      const h = parseInt((parts.find(p => p.type === 'hour') || {}).value || '0', 10);
      const m = parseInt((parts.find(p => p.type === 'minute') || {}).value || '0', 10);
      return h + (m / 60);
    } catch (e) {
      const now = new Date();
      return now.getHours() + (now.getMinutes() / 60);
    }
  }

  function getOpenStatus(b) {
    if (b.open_hour === null || b.close_hour === null || b.open_hour === undefined || b.close_hour === undefined) {
      return { isOpen: null, label: 'Jam ' + (b.jam_buka || '-') + '–' + (b.jam_tutup || '-') };
    }
    const nowH = getCurrentWibHour();
    const isOpen = nowH >= b.open_hour && nowH < b.close_hour;
    return {
      isOpen: isOpen,
      label: isOpen ? 'Buka' : 'Tutup'
    };
  }

  // Haversine jarak dalam meter
  function haversineMeters(lat1, lon1, lat2, lon2) {
    const R = 6371000;
    const toRad = d => (d * Math.PI) / 180;
    const dLat = toRad(lat2 - lat1);
    const dLon = toRad(lon2 - lon1);
    const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
              Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) *
              Math.sin(dLon / 2) * Math.sin(dLon / 2);
    return 2 * R * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
  }

  function formatDistance(meters) {
    if (meters === null || meters === undefined || isNaN(meters)) return '';
    if (meters >= 1000) return (meters / 1000).toFixed(1) + ' km';
    return Math.round(meters) + ' m';
  }

  // Inisialisasi Peta Leaflet (semua basemap gratis tanpa API key)
  const baseOsm = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors'
  });

  const baseTopo = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
    maxZoom: 17,
    attribution: '&copy; OpenTopoMap'
  });

  const baseSatelit = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
    maxZoom: 19,
    attribution: 'Tiles &copy; Esri'
  });

  const map = L.map('gisMap', {
    center: INIT_CENTER,
    zoom: INIT_ZOOM,
    layers: [baseOsm],
    zoomControl: true
  });

  L.control.layers({
    'OpenStreetMap': baseOsm,
    'Topografi': baseTopo,
    'Citra Satelit': baseSatelit
  }, {}, { position: 'topright' }).addTo(map);

  L.control.scale({ imperial: false, position: 'bottomright' }).addTo(map);

  // Buat pane khusus poligon wilayah agar selalu di bawah titik marker bengkel
  map.createPane('wilayahPane');
  map.getPane('wilayahPane').style.zIndex = 340;

  const wilayahGroup = L.featureGroup().addTo(map);
  const wilayahLayersById = {};

  WILAYAH_DATA.forEach(function (w) {
    if (!w.geojson) return;
    const baseColor = w.warna || '#173753';
    const layer = L.geoJSON(w.geojson, {
      pane: 'wilayahPane',
      style: function () {
        return {
          color: baseColor,
          weight: 1.8,
          opacity: 0.72,
          dashArray: '5, 4',
          fillColor: baseColor,
          fillOpacity: 0.08
        };
      },
      onEachFeature: function (feature, lyr) {
        const info = escHtml(w.nama_wilayah) + ' (' + Number(w.jumlah_bengkel || 0) + ' bengkel)';
        lyr.bindTooltip(info, {
          sticky: true,
          direction: 'top',
          className: 'gis-wilayah-tooltip'
        });
        lyr.on('mouseover', function () {
          lyr.setStyle({ weight: 2.5, fillOpacity: 0.16 });
        });
        lyr.on('mouseout', function () {
          const activeW = document.getElementById('gisWilayahSelect').value;
          const isSelectedW = activeW && String(w.id_wilayah) === String(activeW);
          lyr.setStyle({
            weight: isSelectedW ? 2.8 : 1.8,
            fillOpacity: isSelectedW ? 0.18 : 0.08
          });
        });
      }
    });
    wilayahGroup.addLayer(layer);
    wilayahLayersById[String(w.id_wilayah)] = layer;
  });

  // Pembuat ikon marker (memakai gambar marker dari tbl_kategori, fallback ke SVG pin tajam)
  function createWorkshopIcon(b, isSelected) {
    const size = isSelected ? 50 : 42;
    if (b.marker_url) {
      return L.icon({
        iconUrl: b.marker_url,
        iconSize: [size, size],
        iconAnchor: [Math.round(size / 2), Math.round(size * 0.93)],
        popupAnchor: [0, -Math.round(size * 0.86)],
        className: isSelected ? 'is-active-marker' : ''
      });
    }

    const fill = b.jenis === 'mobil' ? '#185ADB' : '#C92A2A';
    const glyph = b.jenis === 'mobil' ? 'fa-car' : 'fa-motorcycle';
    return L.divIcon({
      className: isSelected ? 'is-active-marker' : '',
      html:
        '<div class="gis-svg-pin" style="width:' + size + 'px;height:' + size + 'px;display:grid;place-items:center;">' +
          '<svg viewBox="0 0 36 44" width="' + size + '" height="' + size + '">' +
            '<path d="M18 1C8.6 1 1 8.6 1 18c0 12.2 17 25 17 25s17-12.8 17-25C35 8.6 27.4 1 18 1z" fill="' + fill + '" stroke="#FFFFFF" stroke-width="2.5"/>' +
          '</svg>' +
          '<i class="fas ' + glyph + '" style="position:absolute;top:' + Math.round(size * 0.27) + 'px;color:#fff;font-size:' + Math.round(size * 0.34) + 'px;"></i>' +
        '</div>',
      iconSize: [size, size],
      iconAnchor: [Math.round(size / 2), size - 2],
      popupAnchor: [0, -(size - 6)]
    });
  }

  function buildPopupHtml(b) {
    const st = getOpenStatus(b);
    const tagClass = b.jenis === 'mobil' ? 'is-mobil' : 'is-motor';
    const tagLabel = b.jenis === 'mobil' ? 'Bengkel Mobil' : 'Bengkel Motor';
    const statusBadge = st.isOpen !== null
      ? '<span class="wc-status ' + (st.isOpen ? 'is-open' : 'is-closed') + '">' + escHtml(st.label) + '</span>'
      : '';
    const distBadge = b._distanceMeters !== undefined && b._distanceMeters !== null
      ? '<span class="wc-dist">' + escHtml(formatDistance(b._distanceMeters)) + '</span>'
      : '';
    const photoHtml = b.foto_url
      ? '<img src="' + escHtml(b.foto_url) + '" alt="Foto ' + escHtml(b.nama_bengkel) + '" class="gp-photo" loading="lazy" onerror="this.style.display=\'none\'">'
      : '';
    const gmapsUrl = 'https://www.google.com/maps/dir/?api=1&destination=' + encodeURIComponent(b.latitude + ',' + b.longitude);
    const coordStr = Number(b.latitude).toFixed(5) + ', ' + Number(b.longitude).toFixed(5);

    return (
      '<div class="gp-card">' +
        photoHtml +
        '<div class="gp-body">' +
          '<div class="gp-badges">' +
            '<span class="wc-tag ' + tagClass + '">' + escHtml(tagLabel) + '</span>' +
            statusBadge +
            distBadge +
          '</div>' +
          '<h3 class="gp-title">' + escHtml(b.nama_bengkel) + '</h3>' +
          '<p class="gp-addr">' + escHtml(b.alamat) + '</p>' +
          '<div class="gp-specs">' +
            '<div class="gp-spec-row"><span>Wilayah</span><strong>' + escHtml(b.nama_wilayah) + '</strong></div>' +
            '<div class="gp-spec-row"><span>Jam Operasional</span><code>' + escHtml(b.jam_buka) + ' – ' + escHtml(b.jam_tutup) + ' WIB</code></div>' +
            '<div class="gp-spec-row"><span>Koordinat</span><code>' + escHtml(coordStr) + '</code></div>' +
          '</div>' +
          '<div class="gp-actions">' +
            '<a href="' + escHtml(gmapsUrl) + '" target="_blank" rel="noopener noreferrer" class="gp-btn-primary">' +
              '<i class="fas fa-directions" aria-hidden="true"></i> Petunjuk Rute' +
            '</a>' +
            '<button type="button" class="gp-btn-copy" data-copy-coord="' + escHtml(coordStr) + '" title="Salin koordinat">' +
              '<i class="far fa-copy" aria-hidden="true"></i> Salin' +
            '</button>' +
          '</div>' +
        '</div>' +
      '</div>'
    );
  }

  // State Aplikasi GIS
  const state = {
    query: '',
    category: 'all',
    wilayahId: '',
    selectedId: null,
    userLocation: null,
    sortByDistance: false
  };

  const markersLayer = L.featureGroup().addTo(map);
  const markersById  = {};
  let userMarker     = null;

  // Delegasi tombol salin koordinat pada popup peta
  document.addEventListener('click', function (e) {
    const copyBtn = e.target.closest('[data-copy-coord]');
    if (!copyBtn) return;
    const coord = copyBtn.getAttribute('data-copy-coord');
    if (navigator.clipboard && coord) {
      navigator.clipboard.writeText(coord).then(function () {
        showToast('Koordinat disalin: ' + coord);
      });
    }
  });

  function selectWorkshop(id, shouldFly) {
    state.selectedId = id;

    Object.keys(markersById).forEach(function (key) {
      const entry = markersById[key];
      const isSel = Number(key) === Number(id);
      entry.marker.setIcon(createWorkshopIcon(entry.data, isSel));
    });

    document.querySelectorAll('.workshop-card').forEach(function (card) {
      const isSel = Number(card.getAttribute('data-id')) === Number(id);
      card.classList.toggle('is-selected', isSel);
      if (isSel && !shouldFly) {
        card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }
    });

    const target = markersById[String(id)];
    if (target && shouldFly) {
      // Jika sedang di layar HP mode daftar, pindah otomatis ke peta saat pengguna klik lihat peta
      const wb = document.getElementById('gisWorkbench');
      if (window.innerWidth <= 920 && wb.getAttribute('data-mobile-view') === 'list') {
        setMobileView('map');
      }
      map.flyTo([target.data.latitude, target.data.longitude], Math.max(map.getZoom(), 16), {
        duration: 0.65
      });
      setTimeout(function () {
        target.marker.openPopup();
      }, 300);
    }
  }

  function getFilteredList() {
    const q = state.query.trim().toLowerCase();

    const filtered = BENGKEL_DATA.filter(function (b) {
      if (state.category !== 'all' && b.jenis !== state.category) {
        return false;
      }
      if (state.wilayahId !== '' && String(b.id_wilayah) !== String(state.wilayahId)) {
        return false;
      }
      if (q !== '') {
        const haystack = (b.nama_bengkel + ' ' + b.alamat + ' ' + b.nama_wilayah + ' ' + b.kategori).toLowerCase();
        if (haystack.indexOf(q) === -1) return false;
      }
      return true;
    });

    if (state.sortByDistance && state.userLocation) {
      filtered.sort(function (a, b) {
        return (a._distanceMeters ?? Infinity) - (b._distanceMeters ?? Infinity);
      });
    }

    return filtered;
  }

  function renderAll(fitToResult) {
    const list = getFilteredList();
    const listEl = document.getElementById('gisDirectoryList');
    const countEl = document.getElementById('gisVisibleCount');
    const mobileBadge = document.getElementById('mobileCountBadge');
    const resetBtn = document.getElementById('gisResetBtn');

    countEl.textContent = String(list.length);
    if (mobileBadge) mobileBadge.textContent = String(list.length);

    const hasFilter = state.query !== '' || state.category !== 'all' || state.wilayahId !== '' || state.sortByDistance;
    resetBtn.style.display = hasFilter ? 'inline-block' : 'none';

    // Render ulang layer marker
    markersLayer.clearLayers();
    Object.keys(markersById).forEach(k => delete markersById[k]);

    list.forEach(function (b) {
      const isSel = Number(b.id_bengkel) === Number(state.selectedId);
      const marker = L.marker([b.latitude, b.longitude], {
        icon: createWorkshopIcon(b, isSel),
        title: b.nama_bengkel
      });

      marker.bindPopup(buildPopupHtml(b), { maxWidth: 290 });
      marker.on('click', function () {
        selectWorkshop(b.id_bengkel, false);
      });

      markersLayer.addLayer(marker);
      markersById[String(b.id_bengkel)] = { marker: marker, data: b };
    });

    // Sorot poligon kecamatan yang dipilih
    Object.keys(wilayahLayersById).forEach(function (idW) {
      const lyr = wilayahLayersById[idW];
      const isSelectedW = state.wilayahId !== '' && String(idW) === String(state.wilayahId);
      lyr.setStyle({
        weight: isSelectedW ? 2.8 : 1.8,
        fillOpacity: isSelectedW ? 0.18 : 0.08
      });
    });

    // Render kartu direktori
    if (list.length === 0) {
      listEl.innerHTML =
        '<div class="gis-empty-state">' +
          '<i class="fas fa-map-marked-alt" style="font-size:1.5rem;color:var(--ink-muted);" aria-hidden="true"></i>' +
          '<h3>Tidak ada titik bengkel yang cocok</h3>' +
          '<p>Belum ada bengkel terdaftar pada kombinasi pencarian atau wilayah kecamatan ini.</p>' +
          '<button type="button" class="gis-empty-btn" id="btnEmptyReset">Tampilkan Semua Bengkel</button>' +
        '</div>';
      const emptyReset = document.getElementById('btnEmptyReset');
      if (emptyReset) emptyReset.addEventListener('click', resetFilters);
    } else {
      listEl.innerHTML = list.map(function (b) {
        const st = getOpenStatus(b);
        const isSel = Number(b.id_bengkel) === Number(state.selectedId);
        const tagClass = b.jenis === 'mobil' ? 'is-mobil' : 'is-motor';
        const fallbackIcon = b.jenis === 'mobil' ? 'fa-car' : 'fa-motorcycle';
        const thumbHtml = b.foto_url
          ? '<img src="' + escHtml(b.foto_url) + '" alt="Foto ' + escHtml(b.nama_bengkel) + '" loading="lazy" onerror="this.parentNode.innerHTML=\'<i class=&quot;fas ' + fallbackIcon + '&quot;></i>\'">'
          : '<i class="fas ' + fallbackIcon + '" aria-hidden="true"></i>';
        const statusHtml = st.isOpen !== null
          ? '<span class="wc-status ' + (st.isOpen ? 'is-open' : 'is-closed') + '">' + escHtml(st.label) + '</span>'
          : '';
        const distHtml = b._distanceMeters !== undefined && b._distanceMeters !== null
          ? '<span class="wc-dist"><i class="fas fa-route" aria-hidden="true"></i> ' + escHtml(formatDistance(b._distanceMeters)) + '</span>'
          : '';
        const gmapsUrl = 'https://www.google.com/maps/dir/?api=1&destination=' + encodeURIComponent(b.latitude + ',' + b.longitude);

        return (
          '<article class="workshop-card' + (isSel ? ' is-selected' : '') + '" role="listitem" tabindex="0" data-id="' + b.id_bengkel + '" data-jenis="' + escHtml(b.jenis) + '">' +
            '<div class="wc-top">' +
              '<div class="wc-thumb">' + thumbHtml + '</div>' +
              '<div class="wc-body">' +
                '<div class="wc-badges">' +
                  '<span class="wc-tag ' + tagClass + '">' + escHtml(b.kategori) + '</span>' +
                  statusHtml +
                  distHtml +
                '</div>' +
                '<h2 class="wc-title">' + escHtml(b.nama_bengkel) + '</h2>' +
                '<p class="wc-addr">' + escHtml(b.alamat) + '</p>' +
              '</div>' +
            '</div>' +
            '<div class="wc-footer">' +
              '<div class="wc-meta">' +
                '<span title="Jam operasional"><i class="far fa-clock" aria-hidden="true"></i> ' + escHtml(b.jam_buka) + '–' + escHtml(b.jam_tutup) + '</span>' +
                '<span title="Wilayah">' + escHtml(b.nama_wilayah.replace(/^Kecamatan\s+/i, 'Kec. ')) + '</span>' +
              '</div>' +
              '<div class="wc-actions">' +
                '<a href="' + escHtml(gmapsUrl) + '" target="_blank" rel="noopener noreferrer" class="wc-action-link" onclick="event.stopPropagation();" title="Buka petunjuk arah Google Maps">' +
                  'Rute <i class="fas fa-external-link-alt" style="font-size:0.64rem;" aria-hidden="true"></i>' +
                '</a>' +
              '</div>' +
            '</div>' +
          '</article>'
        );
      }).join('');

      listEl.querySelectorAll('.workshop-card').forEach(function (card) {
        const id = Number(card.getAttribute('data-id'));
        card.addEventListener('click', function () {
          selectWorkshop(id, true);
        });
        card.addEventListener('keydown', function (ev) {
          if (ev.key === 'Enter' || ev.key === ' ') {
            ev.preventDefault();
            selectWorkshop(id, true);
          }
        });
      });
    }

    // Sesuaikan cakupan peta bila diminta
    if (fitToResult) {
      if (list.length > 0) {
        map.fitBounds(markersLayer.getBounds(), { padding: [54, 54], maxZoom: 15 });
      } else if (state.wilayahId !== '' && wilayahLayersById[String(state.wilayahId)]) {
        map.fitBounds(wilayahLayersById[String(state.wilayahId)].getBounds(), { padding: [36, 36] });
      }
    }
  }

  function resetFilters() {
    state.query = '';
    state.category = 'all';
    state.wilayahId = '';
    state.sortByDistance = false;

    const searchInput = document.getElementById('gisSearchInput');
    searchInput.value = '';
    document.getElementById('gisSearchClear').style.display = 'none';
    document.getElementById('gisSearchKbd').style.display = 'inline-block';
    document.getElementById('gisWilayahSelect').value = '';
    document.getElementById('gisNearbyBtn').classList.remove('is-active');

    BENGKEL_DATA.forEach(function (b) {
      delete b._distanceMeters;
    });
    if (userMarker) {
      map.removeLayer(userMarker);
      userMarker = null;
    }

    document.querySelectorAll('.gis-cat-btn').forEach(function (btn) {
      btn.setAttribute('aria-pressed', btn.getAttribute('data-cat') === 'all' ? 'true' : 'false');
    });

    renderAll(true);
  }

  // Event: Pencarian
  const searchInput = document.getElementById('gisSearchInput');
  const searchClear = document.getElementById('gisSearchClear');
  const searchKbd   = document.getElementById('gisSearchKbd');

  searchInput.addEventListener('input', function () {
    state.query = this.value;
    const hasText = this.value.length > 0;
    searchClear.style.display = hasText ? 'inline-flex' : 'none';
    searchKbd.style.display = hasText ? 'none' : 'inline-block';
    renderAll(false);
  });

  searchClear.addEventListener('click', function () {
    searchInput.value = '';
    state.query = '';
    searchClear.style.display = 'none';
    searchKbd.style.display = 'inline-block';
    searchInput.focus();
    renderAll(false);
  });

  // Shortcut '/' untuk fokus pencarian
  document.addEventListener('keydown', function (e) {
    if (e.key === '/' && document.activeElement !== searchInput && !['INPUT', 'TEXTAREA', 'SELECT'].includes((document.activeElement || {}).tagName)) {
      e.preventDefault();
      searchInput.focus();
    }
  });

  // Event: Kategori
  document.querySelectorAll('.gis-cat-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      state.category = this.getAttribute('data-cat');
      document.querySelectorAll('.gis-cat-btn').forEach(function (b) {
        b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
      });
      renderAll(true);
    });
  });

  // Event: Wilayah Kecamatan
  document.getElementById('gisWilayahSelect').addEventListener('change', function () {
    state.wilayahId = this.value;
    renderAll(true);
  });

  // Event: Reset Filter
  document.getElementById('gisResetBtn').addEventListener('click', resetFilters);

  // Event: Toggle Layer Batas Kecamatan
  document.getElementById('toggleWilayahLayer').addEventListener('change', function () {
    if (this.checked) {
      map.addLayer(wilayahGroup);
    } else {
      map.removeLayer(wilayahGroup);
    }
  });

  // Event: Kontrol Fokus Peta
  document.getElementById('btnFitMarkers').addEventListener('click', function () {
    if (markersLayer.getLayers().length > 0) {
      map.fitBounds(markersLayer.getBounds(), { padding: [54, 54], maxZoom: 15 });
    } else if (BENGKEL_DATA.length > 0) {
      const allBounds = L.latLngBounds(BENGKEL_DATA.map(b => [b.latitude, b.longitude]));
      map.fitBounds(allBounds, { padding: [54, 54], maxZoom: 15 });
    }
  });

  document.getElementById('btnFitWilayah').addEventListener('click', function () {
    if (wilayahGroup.getLayers().length > 0) {
      if (!map.hasLayer(wilayahGroup)) {
        map.addLayer(wilayahGroup);
        document.getElementById('toggleWilayahLayer').checked = true;
      }
      map.fitBounds(wilayahGroup.getBounds(), { padding: [28, 28] });
    }
  });

  // Pembaca koordinat kursor secara langsung
  const coordReadout = document.getElementById('gisCoordReadout');
  map.on('mousemove', function (e) {
    if (coordReadout) {
      coordReadout.textContent = 'LAT ' + e.latlng.lat.toFixed(5) + ' · LNG ' + e.latlng.lng.toFixed(5);
    }
  });

  // Event: GPS Bengkel Terdekat (PostGIS API + Haversine)
  const nearbyBtn = document.getElementById('gisNearbyBtn');
  nearbyBtn.addEventListener('click', function () {
    if (!navigator.geolocation) {
      showToast('Browser tidak mendukung fitur lokasi GPS.');
      return;
    }

    showToast('Mendeteksi posisi GPS Anda...');
    navigator.geolocation.getCurrentPosition(
      function (pos) {
        const uLat = pos.coords.latitude;
        const uLng = pos.coords.longitude;
        state.userLocation = { lat: uLat, lng: uLng };
        state.sortByDistance = true;
        nearbyBtn.classList.add('is-active');

        if (userMarker) map.removeLayer(userMarker);
        userMarker = L.marker([uLat, uLng], {
          icon: L.divIcon({
            className: '',
            html: '<div class="gis-user-beacon" title="Lokasi Anda"></div>',
            iconSize: [16, 16],
            iconAnchor: [8, 8]
          })
        }).addTo(map).bindPopup('<strong>Lokasi Anda Saat Ini</strong><br><small>' + uLat.toFixed(5) + ', ' + uLng.toFixed(5) + '</small>');

        // Hitung jarak ke seluruh bengkel terlebih dahulu
        BENGKEL_DATA.forEach(function (b) {
          b._distanceMeters = haversineMeters(uLat, uLng, b.latitude, b.longitude);
        });

        // Sinkronkan jarak presisi PostGIS dari endpoint /api/bengkel/terdekat
        fetch(NEARBY_API + '?lat=' + encodeURIComponent(uLat) + '&lng=' + encodeURIComponent(uLng) + '&radius=50000')
          .then(res => res.ok ? res.json() : null)
          .then(json => {
            if (json && Array.isArray(json.data)) {
              const distMap = {};
              json.data.forEach(row => {
                if (row.id_bengkel && row.jarak_meter !== undefined) {
                  distMap[String(row.id_bengkel)] = parseFloat(row.jarak_meter);
                }
              });
              BENGKEL_DATA.forEach(b => {
                if (distMap[String(b.id_bengkel)] !== undefined) {
                  b._distanceMeters = distMap[String(b.id_bengkel)];
                }
              });
            }
          })
          .catch(function () {})
          .finally(function () {
            renderAll(false);
            const sorted = getFilteredList();
            if (sorted.length > 0) {
              const nearest = sorted[0];
              const groupBounds = L.latLngBounds([[uLat, uLng], [nearest.latitude, nearest.longitude]]);
              map.fitBounds(groupBounds, { padding: [64, 64], maxZoom: 15 });
              showToast('Bengkel terdekat: ' + nearest.nama_bengkel + ' (' + formatDistance(nearest._distanceMeters) + ')');
            }
          });
      },
      function () {
        showToast('Akses lokasi ditolak atau GPS belum aktif.');
      },
      { enableHighAccuracy: true, timeout: 8000 }
    );
  });

  // Mobile Tab Switcher
  function setMobileView(mode) {
    const wb = document.getElementById('gisWorkbench');
    wb.setAttribute('data-mobile-view', mode);
    document.getElementById('tabMobileMap').classList.toggle('is-active', mode === 'map');
    document.getElementById('tabMobileList').classList.toggle('is-active', mode === 'list');
    if (mode === 'map') {
      setTimeout(function () {
        map.invalidateSize();
      }, 60);
    }
  }

  document.querySelectorAll('.gis-mobile-tab').forEach(function (tab) {
    tab.addEventListener('click', function () {
      setMobileView(this.getAttribute('data-target'));
    });
  });

  window.addEventListener('resize', function () {
    map.invalidateSize();
  });

  // Render perdana & fokuskan ke seluruh titik bengkel di Bumiayu
  renderAll(true);
})();
</script>
