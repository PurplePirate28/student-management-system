$(function () {
  $('#sidebarToggle').on('click', function () { $('.sidebar').toggleClass('open'); });
  $('.confirm').on('click', function (event) {
    if (!window.confirm('Archive this record?')) event.preventDefault();
  });
  $('#addAssignment').on('click', function () {
    const row = $('.assignment-row:first').clone();
    row.find('select').val('');
    $('#assignmentRows').append(row);
  });
  $(document).on('click', '.remove-row', function () {
    if ($('.assignment-row').length > 1) $(this).closest('.assignment-row').remove();
  });
  $('.score').on('input', function () {
    const max = Number($(this).attr('max'));
    const value = Number($(this).val());
    if (value > max) $(this).val(max);
    if (value < 0) $(this).val(0);
  });
});

