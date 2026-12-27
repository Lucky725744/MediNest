export const showToast = (toast, severity, summary, detail, life = 3000) => {
    toast.add({ severity, summary, detail, life })
}

export const showSuccess = (toast, detail, summary = 'Success') =>
    showToast(toast, 'success', summary, detail)

export const showError = (toast, detail, summary = 'Error') =>
    showToast(toast, 'error', summary, detail)