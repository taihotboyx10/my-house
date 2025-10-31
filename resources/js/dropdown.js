// resources/js/dropdown.js

// ドロップダウン初期化関数
export function initializeDropdowns() {
    // 'data-dropdown-toggle'属性を持つすべてのトグルボタンを取得
    const dropdownToggles = document.querySelectorAll('[data-dropdown-toggle]');

    dropdownToggles.forEach(toggle => {
        // 各トグルに対応するドロップダウンパネルを取得
        const dropdownId = toggle.getAttribute('data-dropdown-toggle');
        const dropdownPanel = document.getElementById(dropdownId);

        if (!dropdownPanel) {
            // ドロップダウンパネルが見つからない場合はコンソールにエラーを出力
            console.error(`Dropdown panel with ID '${dropdownId}' not found.`);
            return;
        }

        // トグルボタンクリック時のイベントリスナー
        toggle.addEventListener('click', (event) => {
            event.stopPropagation(); // 親要素へのイベント伝播を停止
            // ドロップダウンパネルの表示/非表示を切り替え
            dropdownPanel.classList.toggle('hidden');
        });
    });

    // ドキュメント全体のクリックイベントリスナー (ドロップダウン以外をクリックした際に閉じるため)
    document.addEventListener('click', (event) => {
        dropdownToggles.forEach(toggle => {
            const dropdownId = toggle.getAttribute('data-dropdown-toggle');
            const dropdownPanel = document.getElementById(dropdownId);

            if (dropdownPanel && !dropdownPanel.classList.contains('hidden')) {
                // クリックがトグルボタンでもドロップダウンパネル内でもない場合
                if (!toggle.contains(event.target) && !dropdownPanel.contains(event.target)) {
                    // ドロップダウンパネルを非表示
                    dropdownPanel.classList.add('hidden');
                }
            }
        });
    });
} 