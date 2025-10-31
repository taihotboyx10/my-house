import './bootstrap';

// auth.js から関数をインポート
import { togglePasswordVisibility } from './auth';
// dropdown.js から関数をインポート
import { initializeDropdowns } from './dropdown';

// グローバルスコープに関数をアタッチ (Bladeから呼び出せるようにするため)
window.togglePasswordVisibility = togglePasswordVisibility;

// DOMが読み込まれた後に関数を実行
document.addEventListener('DOMContentLoaded', () => {
    // ドロップダウンを初期化
    initializeDropdowns();

    // パスワード表示切り替え機能を持つ全ての要素にイベントリスナーを設定
    const passwordToggles = document.querySelectorAll('[data-toggle-password]');
    passwordToggles.forEach(toggle => {
        const targetId = toggle.getAttribute('data-toggle-password');
        const targetInput = document.getElementById(targetId);
        if (targetInput) {
            toggle.addEventListener('click', () => {
                togglePasswordVisibility(targetId, toggle);
            });
        }
    });
});

console.log('app.js loaded, togglePasswordVisibility is globally available, and dropdowns initialized.');
