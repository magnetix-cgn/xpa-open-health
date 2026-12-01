<?php

return [
    'version' => '1.0',
    'updated' => '2026-12-01',
    'de' => [
        'title' => 'xPA: Eine Patientenakte, die dir Überblick geben soll',
        'intro' => 'Ein Arztbrief hier, ein Laborbericht dort, ein Foto auf dem Telefon: Gesundheitsunterlagen sind oft verstreut. xPA Open Health ist die Idee einer persönlichen digitalen Patientenakte, die diese Informationen übersichtlich zusammenbringen soll. Du sollst deine Unterlagen wiederfinden, ihren Zusammenhang verstehen und bewusst entscheiden können, wem du etwas zeigst. Die Patientenakte wird entwickelt und ist heute noch nicht nutzbar.',
        'sections' => [
            [
                'heading' => 'So könnte dein Alltag mit xPA aussehen',
                'text' => 'Nach einer geschützten Anmeldung würdest du deine eigene Akte öffnen. Dort könntest du Befunde und Arztbriefe ablegen, einen Praxisbesuch notieren und passende Dokumente miteinander verbinden. Eine Zeitachse soll zeigen, wann etwas passiert ist. Vor einem Termin könntest du relevante Unterlagen gezielt heraussuchen. Die Akte soll beim Ordnen helfen; sie stellt keine Diagnose und ersetzt kein ärztliches Gespräch.',
            ],
            [
                'heading' => 'Du wählst, wem du den Betrieb anvertraust',
                'text' => 'xPA soll unabhängig auf einem eigenen Server oder bei einem gewählten Betreiber laufen können. Jede Instanz hätte ihre eigene Datenhaltung und Verantwortung. Das Ziel ist keine zentrale Sammlung aller Patientenakten. Ein Export mit Dokumenten und verständlichen Metadaten soll einen späteren Wechsel ermöglichen. Unabhängige Installation, Import und Wiederherstellung müssen aber erst nachvollziehbar umgesetzt und getestet werden.',
            ],
            [
                'heading' => 'Privat bedeutet nicht automatisch Ende-zu-Ende-verschlüsselt',
                'text' => 'Für den ersten Ausbau ist eine private Standardakte geplant. Andere Konten dürfen darauf nicht zugreifen. Der Betreiber könnte die Inhalte technisch dennoch lesen; dieses Vertrauen muss ausdrücklich sein. Eine spätere Variante soll Inhalte schon auf deinem Gerät verschlüsseln, bevor sie den Server erreichen. Dafür müssen Schlüsselverwaltung, Wiederherstellung und Freigaben sorgfältig entworfen und unabhängig geprüft werden. Keine dieser Schutzvarianten ist bereits als fertige Patientenakte verfügbar.',
            ],
            [
                'heading' => 'Teilen soll eine bewusste Entscheidung sein',
                'text' => 'Später sollen einzelne Unterlagen gezielt für benannte Personen freigegeben werden können. Eine Anmeldung allein wäre keine Erlaubnis, fremde Akten zu lesen. Du müsstest sehen können, was du für wen und für welchen Zeitraum freigibst. Ein Widerruf soll künftigen Zugriff beenden. Bereits heruntergeladene Kopien lassen sich dadurch nicht zuverlässig zurückholen. Diese Freigabefunktionen sind geplant.',
            ],
            [
                'heading' => 'Forschung und Öffentlichkeit bleiben getrennt',
                'text' => 'Eine weitere Zukunftsidee ist freiwillige Sekundärnutzung. Dafür würde eine gesonderte Kopie aufbereitet; deine Originalakte bliebe privat. Forschungszugriff und öffentliche Veröffentlichung wären zwei verschiedene Entscheidungen. Vor jeder Freigabe wären eine vollständige Vorschau und eine ausdrückliche Zustimmung zur genauen Fassung nötig. Namen zu entfernen genügt nicht für Anonymität. Bleibt ein nicht vertretbares Identifizierungsrisiko, müsste die Freigabe gesperrt bleiben.',
            ],
            [
                'heading' => 'Was heute da ist und was noch fehlt',
                'text' => 'Heute gibt es die Projektwebsite, öffentlich einsehbaren Quellcode, eine Roadmap und einen Architekturentwurf zur Diskussion. Anmeldung, private Akten, Uploads und medizinische Freigaben sind noch nicht verfügbar. Bevor echte Gesundheitsdaten eingesetzt werden, fehlen Umsetzung, Tests, Wiederherstellungsnachweise und eine ausdrückliche Abnahme. xPA ist ein offenes Entwicklungsprojekt. Ideen, fachliche Kritik, Code und unabhängige Reviews sollen helfen, daraus eine nachvollziehbare und verlässliche Patientenakte zu machen.',
            ],
        ],
    ],
    'en' => [
        'title' => 'xPA: A patient record designed to help you see the whole picture',
        'intro' => 'A letter from a doctor here, a laboratory report there, a photo on your phone: health documents are often scattered. xPA Open Health is a proposal for a personal digital patient record that would bring this information together. You should be able to find your documents, understand how they relate and make deliberate decisions about whom to show them to. The patient record is in development and cannot be used today.',
        'sections' => [
            [
                'heading' => 'What everyday use could look like',
                'text' => 'After signing in securely, you would open your own record. You could store reports and letters, add a note about a medical visit and connect related documents. A timeline would show when things happened. Before an appointment, you could find the relevant information. The record is intended to help you organise documents; it would not diagnose a condition or replace a conversation with a clinician.',
            ],
            [
                'heading' => 'Choose whom you trust to operate it',
                'text' => 'xPA is intended to run independently on your own server or with an operator you choose. Each instance would have its own data and responsibility. The goal is not a central collection of every patient record. An export containing documents and understandable metadata should support a later move. Independent installation, import and restoration still need to be implemented and tested reproducibly.',
            ],
            [
                'heading' => 'Private does not automatically mean end-to-end encrypted',
                'text' => 'The first stage proposes a private Standard record that other accounts cannot access. Its operator could still technically read its contents; that trust must be explicit. A later option would encrypt content on your device before it reaches the server. Key management, recovery and sharing need careful design and independent review. Neither protection model is already available as a finished patient-record application.',
            ],
            [
                'heading' => 'Sharing should be a deliberate decision',
                'text' => 'A future feature could let you share selected documents with named people. Signing in alone would not grant access to someone else’s record. You should be able to see exactly what you share, with whom and for how long. Revocation should stop future access, but cannot reliably recover copies already downloaded. These sharing features are planned.',
            ],
            [
                'heading' => 'Research and public release remain separate',
                'text' => 'Another future proposal is voluntary secondary use. A separate copy would be prepared while your original record stays private. Research access and public publication would be different decisions. Every release would require a complete preview and explicit consent to the exact version. Removing names does not establish anonymity. Release would have to remain blocked if an unacceptable identification risk remains.',
            ],
            [
                'heading' => 'What exists today and what is still missing',
                'text' => 'Today there is a project website, publicly inspectable source, a roadmap and an architecture draft for discussion. Sign-in, private records, uploads and medical sharing are unavailable. Implementation, tests, recovery evidence and explicit acceptance are still required before real health data can be used. xPA is an open development project. Ideas, expert criticism, code and independent reviews can help turn the proposal into an understandable and dependable patient record.',
            ],
        ],
    ],
];
