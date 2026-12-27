
import { createApp } from 'vue'
import { createPinia } from 'pinia'
import OpenVue from 'openvue/config'
import Aura from '@openvue/themes/aura'

import InputText from 'openvue/inputtext'
import Password from 'openvue/password'
import Checkbox from 'openvue/checkbox'
import Button from 'openvue/button'
import Card from 'openvue/card'
import ToggleSwitch from 'openvue/toggleswitch'
import Drawer from 'openvue/drawer'
import DataTable from 'openvue/datatable'
import Column from 'openvue/column'
import Toast from 'openvue/toast'
import ToastService from 'openvue/toastservice'
import Select from 'openvue/select'
import Menu from 'openvue/menu'
import MultiSelect from 'openvue/multiselect'
import Textarea from 'openvue/textarea'
import FileUpload from 'openvue/fileupload'
import AutoComplete from 'openvue/autocomplete';
import FloatLabel from 'openvue/floatlabel';
import Tag from 'openvue/tag';
import DatePicker from 'openvue/datepicker';
import InputNumber from 'openvue/inputnumber';
import Message from 'openvue/message'

import App from './App.vue'
import router from './router'
import './style.css'

const app = createApp(App)

app.use(createPinia())
app.use(router)
app.use(OpenVue, { theme: { preset: Aura } })

app.component('InputText', InputText)
app.component('Password', Password)
app.component('Checkbox', Checkbox)
app.component('Button', Button)
app.component('Card', Card)
app.component('ToggleSwitch', ToggleSwitch)
app.component('Drawer', Drawer)
app.component('DataTable', DataTable)
app.component('Column', Column)
app.use(ToastService)
app.component('Toast', Toast)
app.component('Select', Select)
app.component('Menu', Menu)
app.component('MultiSelect', MultiSelect)
app.component('Textarea', Textarea)
app.component('FileUpload', FileUpload)
app.component('AutoComplete', AutoComplete)
app.component('FloatLabel', FloatLabel)
app.component('Tag', Tag)
app.component('DatePicker', DatePicker)
app.component('InputNumber', InputNumber)
app.component('Message', Message)


app.mount('#app')
