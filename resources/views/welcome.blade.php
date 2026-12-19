<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101d35">
    <link rel="icon" type="image/png" href="{{ asset('images/logo1.png') }}">

    <title>Calendário de Eventos | ADTC2</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            color-scheme: light;
            --ink: #14223a;
            --muted: #526175;
            --line: #e1e7f0;
            --blue: #2458d8;
            --navy: #101d35;
            --surface: #fff;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body.adtc-public {
            margin: 0;
            min-height: 100vh;
            font-family: 'Instrument Sans', Inter, system-ui, -apple-system, "Segoe UI", sans-serif;
            color: var(--ink);
            background: #f3f6fb;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }
        .adtc-public button { font-family: inherit; }
        .adtc-public a { text-decoration: none; }
        .adtc-public a, .adtc-public button { -webkit-tap-highlight-color: transparent; }
        .adtc-public :focus-visible {
            outline: 3px solid #3268e8;
            outline-offset: 3px;
        }
        .adtc-public .container {
            width: min(1200px, calc(100% - clamp(28px, 6vw, 80px)));
            max-width: none;
            margin-inline: auto;
        }

        /* Identidade e acesso ao painel */
        .site-header {
            background: var(--surface);
            border-bottom: 1px solid var(--line);
        }
        .header-inner {
            min-height: 88px;
            padding-block: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }
        .brand {
            display: flex;
            align-items: center;
            flex: 0 1 200px;
            min-width: 0;
        }
        .brand-logo {
            display: block;
            width: 100%;
            height: auto;
            max-height: 67px;
            object-fit: contain;
            object-position: left center;
        }
        .login-link, .nav-button, .close-button, .modal-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            border: 1px solid transparent;
            border-radius: 10px;
            line-height: 1.35;
            font-size: 14px;
            font-weight: 650;
            min-height: 44px;
            transition: background .16s, border-color .16s, color .16s;
        }
        .login-link, .modal-action {
            color: #fff;
            background: var(--blue);
            padding: 12px 18px;
        }
        .login-link { flex-shrink: 0; }
        .login-link:hover, .modal-action:hover { background: #1c46b4; }

        /* Apresentação compacta: o calendário permanece em destaque */
        .hero {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            color: #fff;
            background: radial-gradient(ellipse at 95% 8%, #24467f 0%, transparent 56%),
                        linear-gradient(135deg, #101d35, #132441);
        }
        .hero::after {
            content: "";
            position: absolute;
            z-index: -1;
            right: -90px;
            bottom: -225px;
            width: 390px;
            height: 390px;
            border: 1px solid #aac4ff30;
            border-radius: 50%;
            box-shadow: 0 0 0 55px #aac4ff0c, 0 0 0 110px #aac4ff09;
            pointer-events: none;
        }
        .hero-inner { padding-block: clamp(28px, 4vw, 52px) clamp(38px, 5vw, 64px); }
        .hero h1 {
            margin: 0 0 12px;
            font-weight: 750;
            font-size: clamp(28px, 3.6vw, 45px);
            line-height: 1.15;
            letter-spacing: -.035em;
            overflow-wrap: anywhere;
        }
        .hero p {
            max-width: 670px;
            margin: 0;
            color: #d5e0f1;
            font-size: clamp(14px, 1.4vw, 16px);
            line-height: 1.7;
        }
        .main { position: relative; margin-top: -20px; padding-bottom: 48px; }

        /* Calendário mensal: sete colunas, agenda nos dispositivos pequenos */
        .calendar-panel {
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 18px;
            background: var(--surface);
            box-shadow: 0 12px 40px #14223a0d;
        }
        .calendar-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            padding: clamp(18px, 2.2vw, 26px);
            border-bottom: 1px solid var(--line);
        }
        .toolbar-caption {
            display: block;
            font-size: 12px;
            font-weight: 650;
            color: var(--muted);
            margin: 0 0 3px;
        }
        .calendar-toolbar h2 {
            margin: 0;
            font-size: clamp(23px, 2.6vw, 30px);
            font-weight: 740;
            letter-spacing: -.025em;
            line-height: 1.2;
            text-transform: capitalize;
        }
        .calendar-nav { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .nav-button { background: #fff; border-color: #cfd9e6; color: #34445c; padding: 8px 13px; white-space: nowrap; }
        .nav-button:hover { background: #eff4fe; border-color: #aabdeb; color: #1e4cbe; }
        .nav-button.today { background: #edf3ff; border-color: #d6e2fa; color: #1e4cbe; }
        .calendar-weekdays, .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
        }
        .weekday {
            padding: 12px 4px;
            text-align: center;
            font-size: 12px;
            font-weight: 650;
            background: #f7f9fc;
            color: #526175;
            border-bottom: 1px solid var(--line);
        }
        .calendar-day {
            min-width: 0;
            min-height: 100px;
            padding: 10px 9px 12px;
            border-right: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
        }
        .calendar-day:nth-child(7n) { border-right: 0; }
        .calendar-day.outside { background: #f5f7fa; }
        .calendar-day:not(.outside):hover { background: #fbfcff; }
        .calendar-day.is-today { background: #f7faff; }
        .day-heading { display: flex; align-items: center; }
        .day-number {
            display: inline-grid;
            place-items: center;
            width: 30px;
            height: 30px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            color: #34445c;
        }
        .calendar-day.is-today .day-number { color: #fff; background: var(--blue); }
        .mobile-day-label, .calendar-mobile-empty { display: none; }
        .day-events { display: grid; gap: 6px; margin-top: 7px; min-width: 0; }
        .event-trigger {
            display: block;
            width: 100%;
            min-width: 0;
            text-align: left;
            border: 1px solid #dce6fb;
            border-left: 3px solid #3b6de2;
            border-radius: 8px;
            background: #edf3ff;
            color: #1c469f;
            cursor: pointer;
            padding: 8px;
            overflow-wrap: anywhere;
            transition: background .16s, border-color .16s;
        }
        .event-trigger strong { display: block; font-size: 12px; line-height: 1.4; font-weight: 700; }
        .event-trigger small { display: block; margin-top: 3px; font-size: 11px; line-height: 1.4; }
        .event-trigger:hover { background: #e3ecff; }
        .event-trigger.realizado { border-color: #c1e8d1; border-left-color: #25804e; background: #eaf7ef; color: #166534; }
        .event-trigger.realizado:hover { background: #dcf4e5; }
        .event-trigger.cancelado { border-color: #f4cece; border-left-color: #c34343; background: #fff0f0; color: #a02626; }
        .event-trigger.cancelado:hover { background: #fee4e4; }
        .event-inline-status { display: block; font-size: 11px; font-weight: 650; margin-top: 4px; }
        .video-indicator {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            max-width: 100%;
            width: fit-content;
            margin-top: 6px;
            padding: 4px 7px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 650;
            line-height: 1.3;
            background: #e1f4ea;
            color: #165b37;
        }
        .video-indicator svg { width: 14px; height: 14px; flex-shrink: 0; }
        .event-trigger .video-indicator { background: #dbe6fa; color: #234c9c; }
        .legend {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px 20px;
            padding: 16px clamp(16px, 2.2vw, 26px);
            color: var(--muted);
            font-size: 13px;
        }
        .legend-item { display: inline-flex; align-items: center; gap: 7px; }
        .legend-dot { width: 10px; height: 10px; background: #3b6de2; border-radius: 50%; flex: none; }
        .legend-dot.done { background: #25804e; }
        .legend-dot.cancel { background: #c34343; }

        /* Lista completa, disponível no desktop */
        .section-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin: 34px 0 16px; }
        .section-header h2 { margin: 0; font-size: clamp(21px, 2.4vw, 27px); letter-spacing: -.025em; font-weight: 740; }
        .section-header p { margin: 4px 0 0; color: var(--muted); font-size: 14px; }
        .event-count { color: #1e4cbe; background: #e7efff; border-radius: 8px; padding: 6px 10px; font-size: 13px; font-weight: 650; }
        .event-list { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .event-card {
            min-width: 0;
            width: 100%;
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 17px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 15px;
            text-align: left;
            cursor: pointer;
            transition: box-shadow .16s, border-color .16s;
        }
        .event-card:hover { border-color: #aabdeb; box-shadow: 0 6px 20px #14223a0f; }
        .date-chip {
            flex: 0 0 62px;
            min-height: 66px;
            display: grid;
            place-content: center;
            text-align: center;
            border: 1px solid #dce6fa;
            border-radius: 10px;
            background: #edf3ff;
            color: #1e4cbe;
        }
        .date-chip strong { font-size: 24px; font-weight: 740; line-height: 1; }
        .date-chip span { margin-top: 4px; font-size: 12px; text-transform: uppercase; font-weight: 650; }
        .card-info { flex: 1; min-width: 0; }
        .card-title { display: block; font-size: 16px; font-weight: 700; color: var(--ink); line-height: 1.4; overflow-wrap: anywhere; }
        .card-place { display: block; margin-top: 4px; font-size: 13px; color: var(--muted); overflow-wrap: anywhere; }
        .status {
            display: inline-flex;
            align-items: center;
            padding: 4px 9px;
            border-radius: 7px;
            margin-top: 8px;
            color: #1e4cbe;
            background: #e7efff;
            font-weight: 650;
            font-size: 12px;
        }
        .status.realizado { color: #166534; background: #e1f4ea; }
        .status.cancelado { color: #a02626; background: #fde7e7; }
        .empty, .calendar-mobile-empty {
            padding: 30px 20px;
            text-align: center;
            color: var(--muted);
            background: #fff;
            font-size: 14px;
        }
        .empty { border: 1px dashed #c7d2e2; border-radius: 14px; }
        .empty strong, .calendar-mobile-empty strong { display: block; color: var(--ink); font-size: 16px; margin-bottom: 6px; }
        .footer { padding: 22px 14px; background: #fff; border-top: 1px solid var(--line); color: var(--muted); text-align: center; font-size: 13px; }

        /* Detalhes e vídeo: modal acessível, conteúdo rolável */
        .event-modal {
            box-sizing: border-box;
            width: min(560px, calc(100% - 24px));
            max-width: 100%;
            max-height: min(88vh, 800px);
            max-height: min(88dvh, 800px);
            overflow-y: auto;
            margin: auto;
            padding: 0;
            border: 1px solid #e0e7f0;
            border-radius: 18px;
            background: #fff;
            color: var(--ink);
            box-shadow: 0 24px 80px #0b173055;
        }
        .event-modal::backdrop { background: #0b1730b8; }
        .modal-head {
            position: sticky;
            top: 0;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 22px;
            background: #101d35;
            color: #fff;
        }
        .modal-head strong { font-size: 15px; font-weight: 650; }
        .close-button { width: 44px; height: 44px; min-height: 44px; background: #ffffff10; color: #fff; border-color: #ffffff42; font-size: 25px; }
        .close-button:hover { background: #ffffff25; }
        .modal-head .close-button:focus-visible { outline-color: #a9c6ff; }
        .modal-body { padding: clamp(19px, 3vw, 30px); }
        .modal-body h2 { margin: 0 0 20px; font-size: clamp(23px, 3vw, 29px); font-weight: 740; line-height: 1.25; letter-spacing: -.025em; overflow-wrap: anywhere; }
        .modal-body dl { margin: 0; }
        .detail-row { display: grid; grid-template-columns: 112px minmax(0, 1fr); gap: 10px; padding: 13px 0; border-bottom: 1px solid var(--line); font-size: 14px; }
        .detail-row dt { font-weight: 650; color: var(--muted); }
        .detail-row dd { margin: 0; overflow-wrap: anywhere; }
        .detail-row .status { margin: 0; }
        .modal-action { width: 100%; margin-top: 24px; min-height: 48px; }
        #modal-evento-video-wrap { margin: 0 0 20px; border-radius: 12px; overflow: hidden; aspect-ratio: 16 / 9; background: #000; }
        #modal-evento-video-wrap[hidden] { display: none; }
        #modal-evento-video { display: block; width: 100%; height: 100%; object-fit: contain; }

        @media (max-width: 1000px) and (min-width: 761px) {
            .calendar-day { padding: 7px 5px; }
            .event-trigger { padding: 6px; }
            .event-trigger strong { font-size: 12px; }
            .event-trigger small { font-size: 11px; }
        }

        /* A agenda linear evita colunas minúsculas e a listagem duplicada. */
        @media (max-width: 760px) {
            .adtc-public .container { width: calc(100% - 28px); }
            .header-inner { min-height: 74px; gap: 12px; }
            .brand { flex-basis: 160px; }
            .brand-logo { max-height: 56px; }
            .login-link { padding-inline: 12px; font-size: 13px; }
            .hero-inner { padding-block: 26px 40px; }
            .main { margin-top: -16px; padding-bottom: 30px; }
            .calendar-panel { border-radius: 14px; }
            .calendar-toolbar { align-items: stretch; flex-direction: column; padding: 17px 15px; gap: 14px; }
            .calendar-nav { display: grid; grid-template-columns: minmax(0,1fr) auto minmax(0,1fr); gap: 6px; }
            .nav-button { padding-inline: 8px; font-size: 13px; }
            .calendar-weekdays { display: none; }
            .calendar-grid { display: block; }
            .calendar-day, .calendar-day.outside { display: none; }
            .calendar-day.has-events {
                display: flex;
                align-items: flex-start;
                min-height: 0;
                padding: 14px 15px;
                border-right: 0;
                gap: 12px;
            }
            .day-heading { flex: 0 0 50px; display: flex; flex-direction: column; gap: 3px; padding-top: 4px; }
            .day-number { width: 40px; height: 40px; background: #edf3ff; color: #1e4cbe; font-size: 17px; font-weight: 740; }
            .mobile-day-label { display: block; font-size: 12px; color: var(--muted); text-align: center; text-transform: capitalize; }
            .day-events { margin-top: 0; flex: 1; gap: 9px; }
            .event-trigger { padding: 12px; min-height: 48px; }
            .event-trigger strong { font-size: 15px; }
            .event-trigger small { font-size: 13px; }
            .event-inline-status { display: block; font-size: 12px; font-weight: 650; margin-top: 6px; }
            .calendar-mobile-empty { display: block; }
            .month-events { display: none; }
            .legend { padding: 15px; gap: 10px 15px; font-size: 12px; }
            .detail-row { grid-template-columns: 1fr; gap: 3px; }
            .event-modal { width: calc(100% - 20px); border-radius: 14px; max-height: 92vh; max-height: 92dvh; }
            .modal-head { padding: 11px 16px; }
        }
        @media (max-width: 360px) {
            .adtc-public .container { width: calc(100% - 20px); }
            .header-inner { gap: 8px; }
            .brand { flex-basis: 130px; }
            .login-link { gap: 4px; padding-inline: 9px; font-size: 12px; }
            .calendar-toolbar { padding-inline: 11px; }
            .nav-button { font-size: 12px; padding-inline: 5px; }
            .calendar-day.has-events { gap: 8px; padding-inline: 11px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .adtc-public *, .adtc-public *::before, .adtc-public *::after {
                animation: none !important;
                transition: none !important;
                scroll-behavior: auto !important;
            }
        }

        /* Acabamento visual e microinterações */
        html { scrollbar-gutter: stable; }
        body.event-dialog-open { overflow: hidden; }
        .site-header { box-shadow: 0 3px 18px #15244308; }
        .hero-inner { animation: public-enter .42s cubic-bezier(.2,.65,.3,1) both; }
        .hero::after { opacity: .84; }
        .calendar-panel { animation: public-enter .44s .06s cubic-bezier(.2,.65,.3,1) both; }
        .calendar-toolbar { gap: 18px; }
        .calendar-toolbar .toolbar-caption { color: #64748b; font-weight: 650; }
        .calendar-summary {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 14px;
            padding: 15px clamp(16px, 2.2vw, 26px);
            border-bottom: 1px solid var(--line);
            background: #fcfdff;
        }
        .calendar-summary .summary-item {
            display: flex;
            align-items: center;
            gap: 8px;
            border: 1px solid var(--line);
            background: #fff;
            border-radius: 10px;
            min-height: 39px;
            padding: 7px 12px;
            color: #34445c;
            font-size: 13px;
        }
        .summary-item strong { color: var(--ink); font-weight: 750; font-variant-numeric: tabular-nums; }
        .calendar-summary .legend-dot { box-shadow: 0 0 0 3px #edf3ff; }
        .calendar-summary .legend-dot.done { box-shadow: 0 0 0 3px #e8f5ed; }
        .calendar-summary .legend-dot.cancel { box-shadow: 0 0 0 3px #fff0f0; }
        .login-link, .nav-button, .event-card, .modal-action, .close-button {
            transition: background .18s, border-color .18s, box-shadow .18s, color .18s, transform .18s;
        }
        .event-trigger { transition: background .18s, box-shadow .18s, border-color .18s; }
        .event-card .card-arrow { color: #75849a; width: 20px; height: 20px; flex: 0 0 20px; transition: transform .18s, color .18s; }
        .event-card:nth-child(-n+6) { animation: public-enter .38s .08s ease-out both; }
        .event-card:nth-child(2n):nth-child(-n+6) { animation-delay: .12s; }
        .event-trigger:active, .login-link:active, .nav-button:active, .modal-action:active { filter: brightness(.94); }
        @media (hover: hover) and (pointer: fine) {
            .login-link:hover, .modal-action:hover { box-shadow: 0 7px 18px #2458d82b; transform: translateY(-1px); }
            .nav-button:hover { box-shadow: 0 4px 12px #14223a0b; transform: translateY(-1px); }
            .event-card:hover { transform: translateY(-3px); box-shadow: 0 10px 28px #14223a14; }
            .event-card:hover .card-arrow { transform: translateX(3px); color: var(--blue); }
            .event-trigger:hover { box-shadow: 0 3px 10px #14223a0c; }
        }
        @keyframes public-enter { from { opacity: .55; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }

        /* Janela de detalhes: conteúdo organizado em blocos, com saída animada */
        .event-modal {
            width: min(610px, calc(100% - 28px));
            border-radius: 22px;
            overflow: auto;
            border: 1px solid #ffffff55;
            box-shadow: 0 30px 90px #08152a66;
        }
        .event-modal[open] { animation: details-enter .24s cubic-bezier(.2,.7,.3,1) both; }
        .event-modal[open].is-closing { animation: details-exit .17s ease-in both; }
        .event-modal::backdrop {
            background: #0b1730b3;
            backdrop-filter: blur(4px);
            animation: backdrop-enter .2s ease-out both;
        }
        .event-modal.is-closing::backdrop { animation: backdrop-exit .17s ease-in both; }
        @keyframes details-enter { from { opacity: 0; transform: translateY(14px) scale(.98); } to { opacity: 1; transform: translateY(0) scale(1); } }
        @keyframes details-exit { from { opacity: 1; transform: translateY(0) scale(1); } to { opacity: 0; transform: translateY(10px) scale(.985); } }
        @keyframes backdrop-enter { from { opacity: 0; } to { opacity: 1; } }
        @keyframes backdrop-exit { from { opacity: 1; } to { opacity: 0; } }
        .modal-head {
            padding: 13px 21px;
            background: linear-gradient(125deg,#101d35,#1a3159);
        }
        .modal-heading { display: flex; align-items: center; gap: 10px; min-width: 0; }
        .modal-heading-icon {
            display: grid;
            place-items: center;
            width: 37px;
            height: 37px;
            border-radius: 11px;
            color: #c3d8ff;
            background: #ffffff19;
            flex: none;
        }
        .modal-heading-icon svg { width: 19px; height: 19px; }
        .modal-head strong { font-size: 14px; font-weight: 680; }
        .close-button { width: 44px; min-width: 44px; height: 44px; border-radius: 11px; }
        .close-button svg { width: 20px; height: 20px; }
        .modal-body { padding: clamp(19px, 4vw, 30px); }
        .modal-intro { margin-bottom: 23px; }
        .modal-body .modal-intro h2 { margin: 0; font-size: clamp(23px,3.3vw,31px); font-weight: 760; line-height: 1.19; }
        .modal-status-line { display: flex; align-items: center; margin-top: 11px; gap: 9px; color: var(--muted); font-size: 13px; }
        .modal-status-line .status { margin: 0; padding: 5px 10px; gap: 6px; font-weight: 680; }
        .modal-status-line .status::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
        .event-detail-grid {
            display: grid;
            grid-template-columns: minmax(0, .85fr) minmax(0, 1.15fr);
            gap: 12px;
        }
        .event-detail-card {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 14px 13px;
            border: 1px solid #e1e7f0;
            border-radius: 13px;
            background: #f7f9fc;
            min-width: 0;
        }
        .event-detail-icon {
            display: grid;
            place-items: center;
            width: 36px;
            height: 36px;
            flex: none;
            background: #e7efff;
            color: #2458d8;
            border-radius: 10px;
        }
        .event-detail-icon svg { width: 19px; height: 19px; }
        .event-detail-card > dl { min-width: 0; }
        .event-detail-card dt { color: #526175; font-size: 12px; font-weight: 650; margin-bottom: 4px; }
        .event-detail-card dd { margin: 0; overflow-wrap: anywhere; color: var(--ink); font-size: 15px; font-weight: 650; line-height: 1.4; }
        .modal-action { margin-top: 23px; min-height: 49px; }
        .modal-action svg { width: 17px; height: 17px; }
        #modal-evento-video-wrap {
            margin: 19px 0 0;
            border-radius: 0;
            overflow: visible;
            aspect-ratio: auto;
            background: transparent;
        }
        #modal-evento-video-wrap[hidden] { display: none; }
        .modal-video-title { margin: 0 0 8px; font-size: 14px; font-weight: 680; color: var(--ink); }
        .event-video-frame { aspect-ratio: 16 / 9; border-radius: 12px; overflow: hidden; background: #0b1220; }
        #modal-evento-video { width: 100%; height: 100%; object-fit: contain; display: block; }
        @media (max-width: 760px) {
            .calendar-summary { padding: 11px 14px; gap: 7px; }
            .calendar-summary .summary-item { padding: 6px 8px; min-height: 35px; font-size: 12px; }
            .event-modal { width: calc(100% - 20px); border-radius: 17px; max-height: 92vh; max-height: 92dvh; }
            .modal-head { padding: 11px 15px; }
            .modal-heading-icon { width: 32px; height: 32px; }
        }
        @media (max-width: 440px) {
            .event-detail-grid { grid-template-columns: 1fr; gap: 9px; }
            .event-detail-card { padding: 12px; }
            .modal-intro { margin-bottom: 17px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .adtc-public *, .adtc-public *::before, .adtc-public *::after {
                animation: none !important;
                transition: none !important;
                scroll-behavior: auto !important;
            }
        }

        /* Escopo do evento e acesso público ao vídeo */
        .event-type-label {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            width: fit-content;
            max-width: 100%;
            border-radius: 6px;
            padding: 3px 7px;
            margin-top: 6px;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.35;
            color: #40536c;
            background: #e8edf4;
            overflow-wrap: anywhere;
        }
        .event-type-label.campo { color: #603798; background: #eee6fc; }
        .event-type-label.congregacao { color: #1e5967; background: #e4f2f4; }
        .event-detail-card--congregation { grid-column: 1 / -1; }
        .modal-video-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            width: 100%;
            min-height: 44px;
            padding: 11px 14px;
            margin-top: 10px;
            border: 1px solid #b9cdf4;
            border-radius: 10px;
            background: #edf3ff;
            color: #1e4cbe;
            font-weight: 680;
            font-size: 14px;
            line-height: 1.4;
            text-align: center;
            transition: background .18s, border-color .18s;
        }
        .modal-video-link:hover { background: #dce9ff; border-color: #94b1e8; }
        .modal-video-link[hidden] { display: none; }
        .modal-video-link svg { width: 18px; height: 18px; flex: none; }
        @media (max-width: 760px) {
            .event-type-label { font-size: 12px; }
        }

        /* Layout final conforme referência visual ADTC2 */
        :root { --ink: #091945; --blue: #064dd8; --navy: #061a43; --line: #e5eaf3; }
        body.adtc-public { display: flex; flex-direction: column; background: #f4f7fc; }
        .adtc-public .container { width: min(1280px, calc(100% - 56px)); }
        .header-inner { min-height: 88px; gap: 16px; }
        .brand { flex-basis: 280px; }
        .brand-logo { max-height: 76px; }
        .login-link { background: #064dd8; padding-inline: 22px; border-radius: 13px; }
        .login-link svg { width: 20px; height: 20px; flex: none; }
        .hero {
            background: linear-gradient(115deg,#061a43,#08459e);
            min-height: 280px;
        }
        .hero::after { display: none; }
        .hero-background {
            position: absolute; inset: 0; width: 100%; height: 100%;
            object-fit: cover; object-position: center 48%; z-index: -2;
        }
        .hero::before {
            content: ""; position: absolute; inset: 0; z-index: -1;
            background: linear-gradient(90deg,#061a43 0%,#09275cf5 29%,#07327ead 48%,#07327e26 69%,transparent 100%);
        }
        .hero-inner { min-height: 280px; padding: 32px 0 88px; display: flex; align-items: flex-start; }
        .hero-copy { display: flex; align-items: flex-start; gap: 20px; max-width: 740px; }
        .hero-icon {
            display: grid; place-items: center; flex: 0 0 72px; width: 72px; height: 72px;
            border-radius: 16px; background: linear-gradient(140deg,#0756dd,#0642a9);
            box-shadow: 0 8px 22px #00163f3b;
        }
        .hero-icon svg { width: 42px; height: 42px; }
        .hero-text { min-width: 0; }
        .hero h1 { margin: 0 0 9px; font-size: clamp(29px,3.1vw,45px); line-height: 1.16; letter-spacing: -.035em; }
        .hero p { max-width: 570px; color: #fff; line-height: 1.55; font-size: clamp(14px,1.45vw,18px); }
        .adtc-public .main { flex: 1; margin-top: -58px; padding-bottom: 32px; z-index: 1; }
        .agenda-layout { display: grid; grid-template-columns: minmax(0,.86fr) minmax(0,1.14fr); gap: 18px; align-items: start; }
        .calendar-panel, .month-events {
            min-width: 0; background: #fff; border: 1px solid #e6ebf2; border-radius: 20px;
            box-shadow: 0 5px 17px #0c245a0c;
        }
        .calendar-panel { padding: 18px; }
        .calendar-toolbar { flex-direction: column; align-items: stretch; gap: 15px; padding: 0; border: 0; text-align: center; }
        .toolbar-caption { display: flex; justify-content: center; align-items: center; gap: 9px; color: var(--ink) !important; font-size: 17px; font-weight: 730; margin-bottom: 5px; }
        .toolbar-caption svg, .section-header h2 svg { width: 25px; height: 25px; color: #073c9c; flex: none; }
        .calendar-toolbar h2 { font-size: clamp(25px,2.5vw,34px); color: var(--ink); font-weight: 790; }
        .calendar-nav { display: grid; grid-template-columns: minmax(0,1fr) minmax(0,.8fr) minmax(0,1fr); gap: 10px; }
        .nav-button { padding-inline: 8px; color: var(--ink); border-color: #edf0f6; border-radius: 11px; box-shadow: 0 2px 5px #14223a0a; }
        .nav-button.today { background: #064dd8; color: #fff; border-color: #064dd8; }
        .nav-button.today:hover { background: #073fae; color: #fff; }
        .calendar-days { margin-top: 16px; }
        .calendar-weekdays, .calendar-grid { display: grid; grid-template-columns: repeat(7,minmax(0,1fr)); }
        .calendar-weekdays { border-radius: 9px; overflow: hidden; background: #eaf0fb; }
        .weekday { background: transparent; border: 0; padding: 7px 1px; color: #14264c; font-size: 13px; font-weight: 700; }
        .calendar-grid { padding-block: 7px 0; }
        .calendar-grid .calendar-day, .calendar-grid .calendar-day.outside {
            display: flex; flex-direction: column; align-items: center; min-height: 43px;
            padding: 2px 0; border: 0; background: transparent; gap: 0; min-width: 0;
        }
        .calendar-grid .day-heading { padding: 0; flex: 0 0 auto; width: 100%; justify-content: center; align-items: center; }
        .calendar-grid .day-number { width: min(100%,46px); height: 33px; border-radius: 10px; color: #101b32; background: transparent; font-size: 16px; font-weight: 730; }
        .calendar-grid .calendar-day.outside .day-number { color: #929caf; font-weight: 500; }
        .calendar-grid .calendar-day.has-events .day-number { background: #d5e4ff; color: #073c9c; }
        .calendar-grid .calendar-day.is-today .day-number { background: #064dd8; color: #fff; }
        .calendar-grid .mobile-day-label { display: none; }
        .calendar-grid .day-events { display: flex; flex-wrap: wrap; justify-content: center; width: 100%; margin: 0; gap: 0; flex: 0 0 auto; }
        .calendar-grid .day-events:empty { display: none; }
        .calendar-grid .event-trigger { display: grid; place-items: center; width: 24px; min-height: 18px; padding: 2px; border: 0; border-radius: 6px; background: transparent; }
        .calendar-grid .event-trigger:hover { background: #e3ecff; }
        .calendar-grid .event-trigger > * { display: none; }
        .calendar-grid .event-trigger::after { content: ""; width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
        .calendar-toggle { display: none; }
        .month-events { display: block; padding: 18px; }
        .calendar-summary { display: grid; grid-template-columns: repeat(3,minmax(0,1fr)); gap: 10px; padding: 0; margin: 0 0 20px; border: 0; background: transparent; }
        .calendar-summary .summary-item { min-width: 0; display: flex; align-items: center; gap: 10px; padding: 12px 10px; border: 0; border-radius: 12px; line-height: 1.3; }
        .summary-item:nth-child(1) { background: #e3edff; color: #0840af; }
        .summary-item:nth-child(2) { background: #e5f5e8; color: #08732d; }
        .summary-item:nth-child(3) { background: #ffe8ea; color: #a72230; }
        .summary-icon { display: grid; place-items: center; flex: 0 0 32px; color: inherit; }
        .summary-icon svg { width: 28px; height: 28px; }
        .summary-item .summary-text { display: flex; flex-direction: column; min-width: 0; overflow-wrap: anywhere; font-size: 12px; font-weight: 700; color: #132347; }
        .summary-item strong { color: #091945; font-size: 27px; line-height: 1; font-weight: 780; }
        .section-header { margin: 0 0 13px; }
        .section-header h2 { font-size: 23px; color: var(--ink); display: flex; align-items: center; gap: 10px; }
        .section-header p, .event-count { display: none; }
        .event-list { grid-template-columns: minmax(0,1fr); gap: 11px; }
        .event-card { position: relative; display: flex; align-items: center; gap: 13px; padding: 13px; border: 1px solid #edf0f6; border-radius: 14px; background: #fff; box-shadow: 0 3px 8px #0c245a0b; }
        .date-chip { flex: 0 0 66px; min-height: 76px; border: 0; border-radius: 10px; color: #0a2051; background: #e1ebfc; }
        .date-chip strong { font-size: 32px; font-weight: 800; }
        .date-chip span { margin-top: 3px; text-transform: capitalize; font-size: 14px; }
        .card-info { border-left: 4px solid #0654e5; padding: 1px 0 1px 13px; min-width: 0; }
        .event-card[data-status="realizado"] .card-info { border-color: #25804e; }
        .event-card[data-status="cancelado"] .card-info { border-color: #c34343; }
        .event-card[data-status="realizado"] .date-chip { color: #166534; background: #eaf7ef; }
        .event-card[data-status="cancelado"] .date-chip { color: #a02626; background: #fff0f0; }
        .card-title { font-size: clamp(15px,1.4vw,20px); font-weight: 770; color: #091945; }
        .card-place { display: flex; align-items: center; gap: 5px; color: #064bc6; font-weight: 650; }
        .card-place svg { width: 15px; height: 15px; flex: none; }
        .card-info .event-type-label { margin-top: 5px; }
        .card-state { display: flex; flex-direction: column; align-items: flex-end; gap: 5px; flex: 0 0 auto; max-width: 30%; }
        .card-state .status { margin: 0; font-size: 12px; gap: 5px; white-space: nowrap; }
        .card-state .status svg { width: 15px; height: 15px; flex: none; }
        .card-state .video-indicator { margin: 0; text-align: left; }
        .event-card .card-arrow { display: none; }
        .footer { margin-top: auto; padding: 20px 14px; color: #132347; font-weight: 650; }
        .footer-inner { display: flex; justify-content: center; align-items: center; gap: 30px; flex-wrap: wrap; }
        .footer-item { display: inline-flex; align-items: center; gap: 10px; }
        .footer-item svg { width: 23px; height: 23px; color: #073c9c; flex: none; }
        .footer-separator { height: 24px; width: 1px; background: #ced8e8; }

        @media (max-width: 1000px) and (min-width: 761px) {
            .adtc-public .container { width: calc(100% - 32px); }
            .agenda-layout { grid-template-columns: minmax(0,.91fr) minmax(0,1.09fr); gap: 12px; }
            .calendar-panel, .month-events { padding: 13px; }
            .calendar-summary { gap: 5px; }
            .calendar-summary .summary-item { gap: 5px; padding: 9px 5px; }
            .summary-icon { flex-basis: 22px; }
            .summary-icon svg { width: 21px; height: 21px; }
            .summary-item .summary-text { font-size: 11px; }
            .event-card { flex-wrap: wrap; gap: 10px; }
            .card-state { flex-basis: 100%; max-width: 100%; flex-direction: row; justify-content: flex-end; }
        }
        @media (max-width: 760px) {
            .adtc-public .container { width: calc(100% - 24px); }
            .header-inner { min-height: 67px; }
            .brand { flex-basis: 190px; }
            .brand-logo { max-height: 57px; }
            .login-link { width: 44px; min-width: 44px; height: 44px; padding: 0; border-radius: 10px; }
            .login-text, .login-arrow { display: none; }
            .hero { min-height: 260px; }
            .hero-background { object-fit: cover; object-position: 74% 66%; }
            .hero::before { background: linear-gradient(180deg,#061a43 0%,#082b6cfa 37%,#084bb2a0 57%,transparent 78%); }
            .hero-inner { min-height: 260px; padding: 20px 0 102px; }
            .hero-copy { gap: 11px; max-width: 100%; }
            .hero-icon { flex-basis: 44px; width: 44px; height: 44px; border-radius: 10px; }
            .hero-icon svg { width: 28px; height: 28px; }
            .hero h1 { font-size: clamp(23px,5.7vw,30px); margin-bottom: 6px; }
            .hero p { font-size: 13px; line-height: 1.45; }
            .adtc-public .main { margin-top: -30px; padding-bottom: 20px; }
            .agenda-layout { display: block; background: #fff; border: 1px solid #e6ebf2; border-radius: 17px; box-shadow: 0 5px 15px #0c245a0c; overflow: hidden; }
            .calendar-panel, .month-events { border: 0; border-radius: 0; box-shadow: none; padding: 12px; }
            .calendar-panel { padding-bottom: 4px; }
            .month-events { padding-top: 8px; }
            .calendar-toolbar { gap: 11px; }
            .toolbar-caption { font-size: 13px; gap: 7px; }
            .toolbar-caption svg { width: 20px; height: 20px; }
            .calendar-toolbar h2 { font-size: 23px; }
            .calendar-nav { gap: 6px; }
            .nav-button { min-height: 38px; font-size: 12px; padding-inline: 4px; border-radius: 9px; }
            .calendar-toggle { display: flex; margin: 6px auto 0; min-height: 30px; align-items: center; gap: 5px; background: transparent; border: 0; color: #0950bf; font-size: 12px; font-weight: 650; cursor: pointer; }
            .calendar-days { display: none; margin-top: 6px; }
            .calendar-panel.is-expanded .calendar-days { display: block; }
            .calendar-grid .calendar-day { min-height: 39px; }
            .calendar-grid .day-number { font-size: 14px; }
            .calendar-summary { gap: 6px; margin-bottom: 12px; }
            .calendar-summary .summary-item { gap: 5px; padding: 9px 5px; border-radius: 9px; }
            .summary-icon { flex-basis: 19px; }
            .summary-icon svg { width: 19px; height: 19px; }
            .summary-item strong { font-size: 23px; }
            .summary-item .summary-text { font-size: 10px; }
            .section-header { margin-bottom: 9px; }
            .section-header h2 { font-size: 16px; }
            .section-header h2 svg { width: 20px; height: 20px; }
            .event-list { gap: 9px; }
            .event-card { gap: 8px; padding: 9px 7px; border-radius: 10px; }
            .date-chip { flex-basis: 45px; min-height: 60px; }
            .date-chip strong { font-size: 25px; }
            .date-chip span { font-size: 12px; }
            .card-info { padding-left: 8px; border-left-width: 3px; }
            .card-title { font-size: 13px; }
            .card-place { font-size: 12px; }
            .card-state { max-width: 34%; }
            .card-state .status { font-size: 10px; padding: 5px; gap: 4px; white-space: normal; }
            .card-state .status svg { width: 12px; height: 12px; }
            .card-state .video-indicator { font-size: 10px; padding: 4px; }
            .footer { padding: 18px 14px; font-size: 12px; }
            .footer-inner { flex-direction: column; gap: 8px; }
            .footer-separator { display: none; }
            .footer-item svg { width: 18px; height: 18px; }
        }
        @media (max-width: 360px) {
            .calendar-panel, .month-events { padding-inline: 8px; }
            .calendar-summary .summary-item { gap: 3px; padding-inline: 4px; }
            .summary-icon { flex-basis: 15px; }
            .summary-icon svg { width: 15px; height: 15px; }
            .summary-item .summary-text { font-size: 9px; }
            .event-card { flex-wrap: wrap; }
            .card-state { flex-basis: 100%; flex-direction: row; justify-content: flex-end; max-width: 100%; }
        }
    </style>
</head>

<body class="adtc-public">

@php
    $inicio = $mes->copy()->startOfMonth();
    $diasNoMes = $mes->daysInMonth;
    $espacosIniciais = $inicio->dayOfWeek;

    $totalCelulas = (int) (
        ceil(($espacosIniciais + $diasNoMes) / 7) * 7
    );

    $hoje = now()->toDateString();

    $nomeMes = \Illuminate\Support\Str::ucfirst(
        $mes->locale('pt_BR')->translatedFormat('F Y')
    );

    $resumoMes = $eventos->countBy(fn ($evento) => $evento->situacao->value);
    $fotoFachada = 'images/fachada-adtc2-banner.png';
    $temFotoFachada = is_file(public_path($fotoFachada));
@endphp

<!-- =========================================
     CABEÇALHO
========================================= -->

<header class="site-header">
    <div class="container header-inner">

        <a
            class="brand"
            href="{{ route('calendario.publico') }}"
            aria-label="Página inicial AD Maranguape II"
        >
            <img
                src="{{ asset('images/logo1.png') }}"
                alt="AD Maranguape II - Ministério Templo Central"
                class="brand-logo"
                width="749" height="473"
            >
        </a>

        @auth
            <a class="login-link" aria-label="Acessar painel" href="{{ route('dashboard') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2z"/></svg>
                <span class="login-text">Acessar painel</span>
                <span class="login-arrow" aria-hidden="true">↗</span>
            </a>
        @else
            <a class="login-link" aria-label="Entrar no sistema" href="{{ route('login') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2z"/></svg>
                <span class="login-text">Entrar no sistema</span>
                <span class="login-arrow" aria-hidden="true">↗</span>
            </a>
        @endauth

    </div>
</header>

<!-- =========================================
     DESTAQUE
========================================= -->

<section class="hero {{ $temFotoFachada ? 'has-photo' : '' }}">
    @if ($temFotoFachada)
        <img class="hero-background" src="{{ asset($fotoFachada) }}" alt="" fetchpriority="high" decoding="async" width="1774" height="887">
    @endif
    <div class="container hero-inner">
        <div class="hero-copy">
            <span class="hero-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M8 15h2m4 0h2m-8 3h2m4 0h2"/></svg></span>
            <div class="hero-text">
                <h1>Agenda de Eventos | Campo</h1>
                <p>Consulte a programação das congregações e acompanhe os eventos do mês. Acesso livre, sem cadastro.</p>
            </div>
        </div>
    </div>
</section>

<!-- =========================================
     CONTEÚDO PRINCIPAL
========================================= -->

<main class="container main">
    <div class="agenda-layout">

    <!-- CALENDÁRIO -->

    <section
        class="calendar-panel"
        aria-label="Calendário mensal de eventos"
    >

        <div class="calendar-toolbar">

            <div>
                <span class="toolbar-caption">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M8 15h2m4 0h2m-8 3h2m4 0h2"/></svg> Calendário de eventos
                </span>

                <h2>{{ $nomeMes }}</h2>
            </div>

            <nav
                class="calendar-nav"
                aria-label="Navegação entre meses"
            >

                <a
                    class="nav-button"
                    href="{{ route('calendario.publico', ['mes' => $mesAnterior]) }}"
                    aria-label="Mês anterior"
                >
                    ← Anterior
                </a>

                <a
                    class="nav-button today"
                    href="{{ route('calendario.publico') }}"
                >
                    Hoje
                </a>

                <a
                    class="nav-button"
                    href="{{ route('calendario.publico', ['mes' => $mesSeguinte]) }}"
                    aria-label="Próximo mês"
                >
                    Próximo →
                </a>

            </nav>

        </div>

        <button type="button" class="calendar-toggle" aria-expanded="false" aria-controls="calendar-days">Ver calendário completo <span aria-hidden="true">⌄</span></button>
        <div id="calendar-days" class="calendar-days">
        <!-- DIAS DA SEMANA -->

        <div class="calendar-weekdays" aria-hidden="true">

            @foreach (['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'] as $diaSemana)

                <div class="weekday">
                    {{ $diaSemana }}
                </div>

            @endforeach

        </div>

        <!-- DIAS DO MÊS -->

        <div class="calendar-grid">

            @for ($celula = 0; $celula < $totalCelulas; $celula++)

                @php
                    $numeroDia = $celula - $espacosIniciais + 1;

                    $dentroDoMes = $numeroDia >= 1
                        && $numeroDia <= $diasNoMes;

                    $dataCelula = $inicio->copy()->addDays($numeroDia - 1);
                    $data = $dentroDoMes ? $dataCelula->format('Y-m-d') : null;

                    $eventosDoDia = $data
                        ? $eventosPorDia->get($data, collect())
                        : collect();
                @endphp

                <div
                    class="calendar-day
                        {{ !$dentroDoMes ? 'outside' : '' }}
                        {{ $data === $hoje ? 'is-today' : '' }}
                        {{ $eventosDoDia->isNotEmpty() ? 'has-events' : '' }}"
                >

                    @if ($dentroDoMes)

                        <div class="day-heading">
                            <time class="day-number" datetime="{{ $data }}" @if($data === $hoje) aria-current="date" @endif>
                                {{ $numeroDia }}
                            </time>
                            <span class="mobile-day-label">
                                {{ $inicio->copy()->addDays($numeroDia - 1)->locale('pt_BR')->translatedFormat('D') }}
                            </span>
                        </div>

                        <div class="day-events">

                            @foreach ($eventosDoDia as $evento)

                                <button
                                    type="button"
                                    class="event-trigger {{ $evento->situacao->value }}"
                                    title="{{ $evento->evento }} — {{ $evento->situacao->label() }}"
                                    data-evento-detalhes
                                    data-titulo="{{ $evento->evento }}"
                                    data-tipo="{{ $evento->tipo?->label() ?? 'Não informado' }}"
                                    data-data="{{ $evento->dt_evento->locale('pt_BR')->translatedFormat('d/m/Y') }}"
                                    data-congregacao="{{ $evento->congregacao?->nome ?? 'Não informada' }}"
                                    data-situacao="{{ $evento->situacao->label() }}"
                                    data-status="{{ $evento->situacao->value }}"
                                    data-video-src="{{ filled($evento->video_path) ? route('eventos.video', $evento) : '' }}"
                                    aria-label="Ver detalhes do evento {{ $evento->evento }}, {{ $evento->dt_evento->format('d/m/Y') }}, {{ $evento->tipo?->label() ?? 'Tipo não informado' }}, {{ $evento->situacao->label() }}"
                                >

                                    <strong>
                                        {{ $evento->evento }}
                                    </strong>

                                    <small>
                                        {{ $evento->congregacao?->nome ?? 'Congregação não informada' }}
                                    </small>

                                    <span class="event-type-label {{ $evento->tipo?->value }}">
                                        {{ $evento->tipo?->label() ?? 'Tipo não informado' }}
                                    </span>

                                    <span class="event-inline-status">{{ $evento->situacao->label() }}</span>

                                    @if (filled($evento->video_path))

                                        <span class="video-indicator">

                                            <svg
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                aria-hidden="true"
                                            >
                                                <path d="m8 5 12 7-12 7V5z"/>
                                            </svg>

                                            Vídeo disponível

                                        </span>

                                    @endif

                                </button>

                            @endforeach

                        </div>

                    @else
                        <div class="day-heading">
                            <time class="day-number" datetime="{{ $dataCelula->format('Y-m-d') }}">{{ $dataCelula->day }}</time>
                        </div>
                    @endif

                </div>

            @endfor

        </div>


        </div>
    </section>

    <!-- =====================================
         EVENTOS DO MÊS
    ====================================== -->

    <section class="month-events" aria-labelledby="titulo-eventos">

        <div class="calendar-summary" aria-label="Resumo de eventos do mês">
            <span class="summary-item">
                <span class="summary-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M8 15h2m4 0h2m-8 3h2m4 0h2"/></svg></span>
                <span class="summary-text"><strong>{{ $resumoMes->get('agendado', 0) }}</strong>Agendados</span>
            </span>
            <span class="summary-item">
                <span class="summary-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="4"/><path d="m7 12 3 3 7-7"/></svg></span>
                <span class="summary-text"><strong>{{ $resumoMes->get('realizado', 0) }}</strong>Realizados</span>
            </span>
            <span class="summary-item">
                <span class="summary-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="4"/><path d="m8 8 8 8m0-8-8 8"/></svg></span>
                <span class="summary-text"><strong>{{ $resumoMes->get('cancelado', 0) }}</strong>Cancelados</span>
            </span>
        </div>

        <div class="section-header">

            <div>
                <h2 id="titulo-eventos">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M8 15h2m4 0h2m-8 3h2m4 0h2"/></svg> Eventos do mês
                </h2>

                <p>
                    Selecione um evento para consultar os detalhes.
                </p>
            </div>

            <span class="event-count">
                {{ $eventos->count() }}
                {{ $eventos->count() === 1 ? 'evento' : 'eventos' }}
            </span>

        </div>

        @if ($eventos->isEmpty())

            <div class="empty">

                <strong>
                    Nenhum evento neste mês
                </strong>

                Use as setas do calendário para consultar outras datas.

            </div>

        @else

            <div class="event-list">

                @foreach ($eventos as $evento)

                    <button
                        type="button"
                        class="event-card"
                        data-evento-detalhes
                        data-titulo="{{ $evento->evento }}"
                        data-tipo="{{ $evento->tipo?->label() ?? 'Não informado' }}"
                        data-data="{{ $evento->dt_evento->locale('pt_BR')->translatedFormat('d/m/Y') }}"
                        data-congregacao="{{ $evento->congregacao?->nome ?? 'Não informada' }}"
                        data-situacao="{{ $evento->situacao->label() }}"
                        data-status="{{ $evento->situacao->value }}"
                        data-video-src="{{ filled($evento->video_path) ? route('eventos.video', $evento) : '' }}"
                        aria-label="Ver detalhes do evento {{ $evento->evento }}, {{ $evento->dt_evento->format('d/m/Y') }}, {{ $evento->tipo?->label() ?? 'Tipo não informado' }}, {{ $evento->situacao->label() }}"
                    >

                        <span class="date-chip">

                            <strong>
                                {{ $evento->dt_evento->format('d') }}
                            </strong>

                            <span>
                                {{ $evento->dt_evento->locale('pt_BR')->translatedFormat('D') }}
                            </span>

                        </span>

                        <span class="card-info">

                            <span class="card-title">
                                {{ $evento->evento }}
                            </span>

                            <span class="card-place">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                                {{ $evento->congregacao?->nome ?? 'Congregação não informada' }}
                            </span>

                            <span class="event-type-label {{ $evento->tipo?->value }}">
                                {{ $evento->tipo?->label() ?? 'Tipo não informado' }}
                            </span>

                        </span>
                        <span class="card-state">
                            <span class="status {{ $evento->situacao->value }}">
                                @if ($evento->situacao->value === 'realizado')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="4"/><path d="m7 12 3 3 7-7"/></svg>
                                @elseif ($evento->situacao->value === 'cancelado')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="4"/><path d="m8 8 8 8m0-8-8 8"/></svg>
                                @else
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M8 15h2m4 0h2m-8 3h2m4 0h2"/></svg>
                                @endif
                                {{ $evento->situacao->label() }}
                            </span>

                            @if (filled($evento->video_path))

                                <span class="video-indicator">

                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >
                                        <path d="m8 5 12 7-12 7V5z"/>
                                    </svg>

                                    Assistir vídeo

                                </span>

                            @endif

                        </span>

                        <svg class="card-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m9 18 6-6-6-6"/>
                        </svg>

                    </button>

                @endforeach

            </div>

        @endif

    </section>

    </div>
</main>

<!-- =========================================
     RODAPÉ
========================================= -->

<footer class="footer">
    <div class="container footer-inner">
        <span class="footer-item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M8 15h2m4 0h2m-8 3h2m4 0h2"/></svg> AGENDA ANUAL ADTC2 | CAMPO © {{ date('Y') }}</span>
        <span class="footer-separator" aria-hidden="true"></span>
        <span class="footer-item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2z"/></svg> Calendário público das congregações</span>
    </div>
</footer>

<!-- =========================================
     MODAL DE DETALHES
========================================= -->

<dialog id="modal-evento" class="event-modal" aria-labelledby="modal-evento-titulo">
    <div class="modal-head">
        <div class="modal-heading">
            <span class="modal-heading-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                    <path d="M16 3v4M8 3v4M3 10h18m5 5 2 2 4-4"/>
                </svg>
            </span>
            <strong>Detalhes do evento</strong>
        </div>
        <button class="close-button" type="button" data-fechar-modal aria-label="Fechar detalhes">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                <path d="m6 6 12 12M18 6 6 18"/>
            </svg>
        </button>
    </div>

    <div class="modal-body">
        <div class="modal-intro">
            <h2 id="modal-evento-titulo"></h2>
            <div class="modal-status-line">
                <span>Situação</span>
                <span class="status" id="modal-evento-situacao"></span>
            </div>
        </div>

        <div class="event-detail-grid">
            <div class="event-detail-card">
                <span class="event-detail-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path d="M16 3v4M8 3v4M3 10h18M8 15h2m4 0h2"/>
                    </svg>
                </span>
                <dl>
                    <dt>Data do evento</dt>
                    <dd id="modal-evento-data"></dd>
                </dl>
            </div>
            <div class="event-detail-card">
                <span class="event-detail-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 13.5 13.5 20a2 2 0 0 1-2.8 0L4 13.3V4h9.3l6.7 6.7a2 2 0 0 1 0 2.8Z"/>
                        <circle cx="8.5" cy="8.5" r="1.2"/>
                    </svg>
                </span>
                <dl>
                    <dt>Tipo de evento</dt>
                    <dd id="modal-evento-tipo"></dd>
                </dl>
            </div>
            <div class="event-detail-card event-detail-card--congregation">
                <span class="event-detail-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/>
                        <circle cx="12" cy="10" r="2.5"/>
                    </svg>
                </span>
                <dl>
                    <dt>Congregação</dt>
                    <dd id="modal-evento-congregacao"></dd>
                </dl>
            </div>
        </div>

        <div id="modal-evento-video-wrap" hidden>
            <p class="modal-video-title">Vídeo do evento</p>
            <div class="event-video-frame">
                <video id="modal-evento-video" controls playsinline preload="metadata">
                    Seu navegador não suporta a reprodução de vídeos.
                </video>
            </div>
            <a id="modal-evento-video-link" class="modal-video-link"
               target="_blank" rel="noopener noreferrer" hidden>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M13 5h6v6m0-6-9 9M19 13v5a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h5"/>
                </svg>
                Assistir vídeo em nova aba
            </a>
        </div>

        <button type="button" class="modal-action" data-fechar-modal>
            Fechar detalhes
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m5 12 4 4L19 6"/>
            </svg>
        </button>
    </div>
</dialog>

<!-- =========================================
     JAVASCRIPT
========================================= -->

<script>
document.addEventListener('DOMContentLoaded', () => {
    const calendarToggle = document.querySelector('.calendar-toggle');
    const calendarPanel = document.querySelector('.calendar-panel');
    calendarToggle?.addEventListener('click', () => {
        const expanded = calendarPanel.classList.toggle('is-expanded');
        calendarToggle.setAttribute('aria-expanded', String(expanded));
        calendarToggle.textContent = expanded ? 'Ocultar calendário' : 'Ver calendário completo';
    });

    const modal = document.getElementById('modal-evento');
    const videoWrap = document.getElementById('modal-evento-video-wrap');
    const video = document.getElementById('modal-evento-video');
    const videoLink = document.getElementById('modal-evento-video-link');
    const title = document.getElementById('modal-evento-titulo');
    const date = document.getElementById('modal-evento-data');
    const type = document.getElementById('modal-evento-tipo');
    const congregation = document.getElementById('modal-evento-congregacao');
    const status = document.getElementById('modal-evento-situacao');
    const closeButton = modal?.querySelector('.close-button');

    if (!modal || !videoWrap || !video || !videoLink || !title || !date || !type || !congregation || !status) return;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let lastTrigger = null;
    let closing = false;
    let closeTimer = null;

    function clearVideo() {
        video.pause();
        if (video.hasAttribute('src')) {
            video.removeAttribute('src');
            video.load();
        }
        videoLink.hidden = true;
        videoLink.removeAttribute('href');
        videoWrap.hidden = true;
    }

    function finishClose() {
        if (closeTimer !== null) {
            window.clearTimeout(closeTimer);
            closeTimer = null;
        }
        if (modal.open) modal.close();
    }

    function closeDetails() {
        if (!modal.open || closing) return;
        closing = true;
        video.pause();

        if (reducedMotion.matches) {
            finishClose();
            return;
        }

        modal.classList.add('is-closing');
        // Fallback para quando animationend não ocorrer.
        closeTimer = window.setTimeout(finishClose, 230);
    }

    modal.addEventListener('animationend', (event) => {
        if (event.target === modal && event.animationName === 'details-exit' && closing) {
            finishClose();
        }
    });

    document.querySelectorAll('[data-evento-detalhes]').forEach((button) => {
        button.addEventListener('click', () => {
            if (modal.open || closing) return;
            lastTrigger = button;
            clearVideo();

            title.textContent = button.dataset.titulo || '';
            date.textContent = button.dataset.data || '';
            type.textContent = button.dataset.tipo || 'Não informado';
            congregation.textContent = button.dataset.congregacao || '';
            status.textContent = button.dataset.situacao || '';
            const state = button.dataset.status || '';
            status.className = 'status ' + (['agendado', 'realizado', 'cancelado'].includes(state) ? state : '');

            const videoSrc = button.dataset.videoSrc || '';
            if (videoSrc) {
                video.src = videoSrc;
                videoLink.href = videoSrc;
                videoLink.hidden = false;
                videoWrap.hidden = false;
                video.load();
            }

            modal.showModal();
            document.body.classList.add('event-dialog-open');
            closeButton?.focus({ preventScroll: true });
        });
    });

    modal.querySelectorAll('[data-fechar-modal]').forEach((button) => {
        button.addEventListener('click', closeDetails);
    });

    modal.addEventListener('click', (event) => {
        if (event.target !== modal) return;
        const rect = modal.getBoundingClientRect();
        const outside = event.clientX < rect.left || event.clientX > rect.right ||
                        event.clientY < rect.top || event.clientY > rect.bottom;
        if (outside) closeDetails();
    });

    modal.addEventListener('cancel', (event) => {
        event.preventDefault();
        closeDetails();
    });

    modal.addEventListener('close', () => {
        if (closeTimer !== null) {
            window.clearTimeout(closeTimer);
            closeTimer = null;
        }
        clearVideo();
        modal.classList.remove('is-closing');
        document.body.classList.remove('event-dialog-open');
        closing = false;
        if (lastTrigger?.isConnected) lastTrigger.focus({ preventScroll: true });
        lastTrigger = null;
    });
});
</script>

</body>
</html>