let div_a = '<div>';

let judul = '<p>SELAMAT DATANG DI APLIKASI SISTEM INFORMASI RUMAH SAKIT FASILITAS MANAJEMEN KEUANGAN DAN JASA MEDIS</p>';

let content_a = '<component_1></component_1>';

let div_b = '</div>';


let gab = div_a + judul + content_a + div_b;

const Home = {
    template: gab
};



Vue.component('component_1', {
    template: component_1,
    data: function () {
        return {
            name: "Ria"
        }
    }
});