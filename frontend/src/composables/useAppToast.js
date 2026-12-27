import { useToast } from 'openvue/usetoast'

export default function useAppToast() {
    const toast = useToast()

    const showSuccess = (message, summary = 'Success') => {
        toast.add({ severity: 'success', summary, detail: message, life: 3000 })
    }

    const showError = (message, summary = 'Error') => {
        toast.add({ severity: 'error', summary, detail: message, life: 4000 })
    }

    const warning = (message, summary = 'Warning') => {
        toast.add({ severity: 'warn', summary, detail: message, life: 3000 })
    }

    const info = (message, summary = 'Information') => {
        toast.add({ severity: 'info', summary, detail: message, life: 3000 })
    }

    return { showSuccess, showError, warning, info }
}