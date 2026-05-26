const toastIcons = {
    success: "fa-check-circle",
    error: "fa-exclamation-circle",
    info: "fa-circle-info",
};

function escapeHtml(value) {
    const div = document.createElement("div");
    div.textContent = value;
    return div.innerHTML;
}

function ensureToastStyles() {
    if (document.getElementById("wl-toast-styles")) {
        return;
    }

    const style = document.createElement("style");
    style.id = "wl-toast-styles";
    style.textContent = `
        .wl-toast-stack {
            position: fixed;
            top: 22px;
            right: 22px;
            z-index: 9999;
            display: grid;
            gap: 12px;
            width: min(360px, calc(100vw - 32px));
            pointer-events: none;
        }

        .wl-toast {
            position: relative;
            display: grid;
            grid-template-columns: 42px 1fr auto;
            align-items: center;
            gap: 12px;
            min-height: 68px;
            padding: 14px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-left: 4px solid var(--toast-color, #ff6b00);
            border-radius: 8px;
            background: rgba(18, 18, 18, 0.96);
            box-shadow: 0 22px 58px rgba(0, 0, 0, 0.36);
            color: #ffffff;
            overflow: hidden;
            pointer-events: auto;
            transform: translateX(16px);
            opacity: 0;
            animation: wlToastIn 0.24s ease forwards;
            backdrop-filter: blur(16px);
        }

        .wl-toast::after {
            content: "";
            position: absolute;
            inset: auto 0 0 0;
            height: 3px;
            background: var(--toast-color, #ff6b00);
            animation: wlToastTimer var(--toast-time, 4s) linear forwards;
            opacity: 0.9;
        }

        .wl-toast-icon {
            width: 42px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(255, 107, 0, 0.14);
            color: var(--toast-color, #ff6b00);
            font-size: 1.15rem;
        }

        .wl-toast-content strong {
            display: block;
            margin-bottom: 2px;
            font-size: 0.94rem;
            font-weight: 800;
        }

        .wl-toast-content span {
            display: block;
            color: rgba(255, 255, 255, 0.76);
            font-size: 0.86rem;
            line-height: 1.45;
        }

        .wl-toast-close {
            width: 28px;
            height: 28px;
            border: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            color: rgba(255, 255, 255, 0.72);
            cursor: pointer;
        }

        .wl-toast-close:hover {
            background: rgba(255, 255, 255, 0.14);
            color: #ffffff;
        }

        .wl-toast.leaving {
            animation: wlToastOut 0.18s ease forwards;
        }

        @keyframes wlToastIn {
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes wlToastOut {
            to {
                transform: translateX(16px);
                opacity: 0;
            }
        }

        @keyframes wlToastTimer {
            to {
                transform: scaleX(0);
                transform-origin: left;
            }
        }

        @media (max-width: 540px) {
            .wl-toast-stack {
                top: 14px;
                right: 16px;
                left: 16px;
                width: auto;
            }
        }
    `;
    document.head.appendChild(style);
}

function getStack() {
    ensureToastStyles();

    let stack = document.querySelector(".wl-toast-stack");

    if (!stack) {
        stack = document.createElement("div");
        stack.className = "wl-toast-stack";
        document.body.appendChild(stack);
    }

    return stack;
}

export function showToast(message, type = "info", title = null, duration = 4000) {
    const colors = {
        success: "#25d366",
        error: "#ff5959",
        info: "#ff6b00",
    };

    const titles = {
        success: "Tudo certo",
        error: "Ops, algo deu errado",
        info: "Aviso",
    };

    const toast = document.createElement("div");
    toast.className = "wl-toast";
    toast.style.setProperty("--toast-color", colors[type] || colors.info);
    toast.style.setProperty("--toast-time", `${duration}ms`);
    toast.innerHTML = `
        <div class="wl-toast-icon"><i class="fas ${toastIcons[type] || toastIcons.info}"></i></div>
        <div class="wl-toast-content">
            <strong>${escapeHtml(title || titles[type] || titles.info)}</strong>
            <span>${escapeHtml(message)}</span>
        </div>
        <button class="wl-toast-close" type="button" aria-label="Fechar aviso">
            <i class="fas fa-times"></i>
        </button>
    `;

    const closeToast = () => {
        toast.classList.add("leaving");
        setTimeout(() => toast.remove(), 180);
    };

    toast.querySelector(".wl-toast-close").addEventListener("click", closeToast);
    getStack().appendChild(toast);
    setTimeout(closeToast, duration);
}
