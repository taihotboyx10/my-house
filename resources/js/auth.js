// パスワード表示切り替え関数
export function togglePasswordVisibility(inputId, iconElement) {
    const passwordInput = document.getElementById(inputId);
    if (!passwordInput) return;

    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);

    // アイコンの切り替え (SVGパスの変更)
    if (type === 'password') {
        // Show password icon (eye)
        iconElement.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-.274.49-.563.96-.868 1.407M1.001 12.748A17.49 17.49 0 0012 20.5c4.131 0 7.838-1.52 10.235-4.012M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>';
    } else {
        // Hide password icon (eye-slash)
        iconElement.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7 .274-.491.564-.962.868-1.408m5.407-3.516A3.002 3.002 0 0012 7.5a3 3 0 100 6M21 12c-1.08.96-2.697 2.478-4.5 3.5M3 12c1.08-.96 2.697-2.478 4.5-3.5M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.875 4.875l14.25 14.25"></path>';
    }
} 