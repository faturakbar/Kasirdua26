const flashData = $('.flash-data').data('flashdata');
const flashGagal = $('.flash-Gagal').data('flashGagal');

if (flashData) {
    Swal.fire({
        // title: 'Data ',
        // text: 'Berhasil '+flashData,
        // icon:'success'
        icon: 'error',
  title: 'Oops...',
  text: 'Something went wrong!'
    });
}  


