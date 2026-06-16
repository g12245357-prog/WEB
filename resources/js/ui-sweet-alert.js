const alertIcons = {
    success: "fa-check-circle",
    error: "fa-circle-exclamation",
    warning: "fa-triangle-exclamation",
    info: "fa-circle-info",
};

function escapeHtml(value) {
    const div = document.createElement("div");
    div.textContent = value;
    return div.innerHTML;
}

function ensureSweetAlertStyles() {
    if (document.getElementById("wl-sweet-alert-styles")) {
        return;
    }

    const style = document.createElement("style");
    style.id = "wl-sweet-alert-styles";
    style.textContent = `
        .wl-alert-backdrop {
            position: fixed;
            inset: 0;
            z-index: 10000;
            display: grid;
            place-items: center;
            padding: 20px;
            background: rgba(0, 0, 0, 0.66);
            backdrop-filter: blur(10px);
            opacity: 0;
            animation: wlAlertBackdropIn 0.2s ease forwards;
        }

        .wl-alert-modal {
            width: min(100%, 430px);
            border: 1px solid rgba(255, 255, 255, 0.13);
            border-top: 3px solid var(--alert-color, #ff6b00);
            border-radius: 8px;
            background: linear-gradient(180deg, rgba(28, 30, 36, 0.98), rgba(15, 16, 20, 0.98));
            box-shadow: 0 30px 90px rgba(0, 0, 0, 0.48);
            color: #ffffff;
            padding: 28px;
            text-align: center;
            transform: translateY(12px) scale(0.96);
            opacity: 0;
            animation: wlAlertModalIn 0.22s ease forwards;
        }

        .wl-alert-icon {
            width: 76px;
            height: 76px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            border: 1px solid color-mix(in srgb, var(--alert-color, #ff6b00) 44%, transparent);
            border-radius: 50%;
            background: color-mix(in srgb, var(--alert-color, #ff6b00) 13%, transparent);
            color: var(--alert-color, #ff6b00);
            font-size: 2rem;
        }

        .wl-alert-title {
            margin: 0 0 10px;
            font-size: 1.45rem;
            font-weight: 800;
            line-height: 1.2;
        }

        .wl-alert-text {
            margin: 0;
            color: rgba(255, 255, 255, 0.75);
            font-size: 0.96rem;
            line-height: 1.6;
        }

        .wl-alert-actions {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 24px;
        }

        .wl-alert-button {
            min-width: 122px;
            min-height: 46px;
            border: 0;
            border-radius: 8px;
            padding: 11px 18px;
            font-weight: 800;
            cursor: pointer;
        }

        .wl-alert-confirm {
            background: linear-gradient(135deg, var(--alert-color, #ff6b00), #d94d00);
            color: #ffffff;
            box-shadow: 0 14px 32px color-mix(in srgb, var(--alert-color, #ff6b00) 28%, transparent);
        }

        .wl-alert-cancel {
            border: 1px solid rgba(255, 255, 255, 0.14);
            background: rgba(255, 255, 255, 0.08);
            color: rgba(255, 255, 255, 0.82);
        }

        .wl-alert-button:hover {
            transform: translateY(-1px);
        }

        .wl-alert-backdrop.leaving {
            animation: wlAlertBackdropOut 0.16s ease forwards;
        }

        @keyframes wlAlertBackdropIn {
            to { opacity: 1; }
        }

        @keyframes wlAlertBackdropOut {
            to { opacity: 0; }
        }

        @keyframes wlAlertModalIn {
            to {
                transform: translateY(0) scale(1);
                opacity: 1;
            }
        }

        @media (max-width: 520px) {
            .wl-alert-modal {
                padding: 24px 18px;
            }

            .wl-alert-actions {
                flex-direction: column-reverse;
            }

            .wl-alert-button {
                width: 100%;
            }
        }
    `;
    document.head.appendChild(style);
}

function buildAlert(options) {
    ensureSweetAlertStyles();

    const type = options.type || "info";
    const colors = {
        success: "#25d366",
        error: "#ff5959",
        warning: "#ffb020",
        info: "#ff6b00",
    };

    const titles = {
        success: "Tudo certo",
        error: "Ops, algo deu errado",
        warning: "Atenção",
        info: "Aviso",
    };

    const backdrop = document.createElement("div");
    backdrop.className = "wl-alert-backdrop";
    backdrop.style.setProperty("--alert-color", colors[type] || colors.info);

    backdrop.innerHTML = `
        <section class="wl-alert-modal" role="dialog" aria-modal="true">
            <div class="wl-alert-icon">
                <i class="fas ${alertIcons[type] || alertIcons.info}"></i>
            </div>
            <h2 class="wl-alert-title">${escapeHtml(options.title || titles[type] || titles.info)}</h2>
            <p class="wl-alert-text">${escapeHtml(options.text || "")}</p>
            <div class="wl-alert-actions">
                ${options.showCancel ? `<button class="wl-alert-button wl-alert-cancel" type="button">${escapeHtml(options.cancelText || "Cancelar")}</button>` : ""}
                <button class="wl-alert-button wl-alert-confirm" type="button">${escapeHtml(options.confirmText || "OK")}</button>
            </div>
        </section>
    `;

    return backdrop;
}

export function showSweetAlert(text, type = "info", title = null, confirmText = "OK") {
    return new Promise((resolve) => {
        const alert = buildAlert({ text, type, title, confirmText });

        const close = () => {
            alert.classList.add("leaving");
            setTimeout(() => {
                alert.remove();
                resolve(true);
            }, 160);
        };

        alert.querySelector(".wl-alert-confirm").addEventListener("click", close);
        document.body.appendChild(alert);
    });
}

export function confirmSweetAlert(text, options = {}) {
    return new Promise((resolve) => {
        const alert = buildAlert({
            text,
            type: options.type || "warning",
            title: options.title || "Tem certeza?",
            confirmText: options.confirmText || "Confirmar",
            cancelText: options.cancelText || "Cancelar",
            showCancel: true,
        });

        const close = (value) => {
            alert.classList.add("leaving");
            setTimeout(() => {
                alert.remove();
                resolve(value);
            }, 160);
        };

        alert.querySelector(".wl-alert-confirm").addEventListener("click", () => close(true));
        alert.querySelector(".wl-alert-cancel").addEventListener("click", () => close(false));
        document.body.appendChild(alert);
    });
}

window.showSweetAlert = showSweetAlert;
window.confirmSweetAlert = confirmSweetAlert;
