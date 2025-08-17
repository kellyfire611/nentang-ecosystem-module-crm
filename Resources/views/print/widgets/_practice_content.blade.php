<table class="table table-bordered">
  <tbody>
    <tr>
      <td class="text-center" colspan="2">
        <h1>{{ $practice->post_title }}</h1>
      </td>
    </tr>
    <tr>
      <td colspan="2">
        {!! $practice->practice_category_name_html !!}
      </td>
    </tr>
    <tr>
      <td>
        {!! $practice->practice_level_html !!}
      </td>
      <td>
        {!! $practice->practice_marks_html !!}
      </td>
    </tr>
    <tr>
      <td>
        Tác giả: {!! $practice->practice_author_display_name_html !!}
      </td>
      <td>
        Ngày đăng: <b>{{ $practice->updated_at->diffForHumans() }}</b>
      </td>
    </tr>
  </tbody>
</table>

<table class="table">
  <tbody>
    <tr>
      <td>
        {!! $practice->post_content !!}
      </td>
    </tr>
  </tbody>
</table>