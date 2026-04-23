  @extends('layout.master')
  
  @section('konten')
            <h2>Form Pendaftaran</h2>

            <form action="{{ url('/register') }}" method="POST">
            @csrf
                <label>First Name:</label><br>
                <input type="text" name="nama_depan" placeholder="Masukkan nama depan"><br><br>

                <label>Last Name:</label><br>
                <input type="text" name="nama_belakang" placeholder="Masukkan nama belakang"><br><br>

                <label>Gender:</label><br>
                <input type="radio" name="gender" value="laki">
                <label>Laki-laki</label><br>

                <input type="radio" name="gender" value="perempuan">
                <label>Perempuan</label><br>

                <input type="radio" name="gender" value="lainnya">
                <label>Lainnya</label><br><br>

                <label>Negara:</label><br>
                <select name="country">
                    <option disabled selected>Pilih negara</option>
                    <option>Indonesia</option>
                    <option>Malaysia</option>
                    <option>Singapura</option>
                    <option>Thailand</option>
                    <option>Lainnya</option>
                </select><br><br>

                <label>Bahasa yang Digunakan:</label><br>
                <input type="checkbox" name="language[]" value="Indonesia" id="indo">
                <label for="indo">Indonesia</label><br>

                <input type="checkbox" name="language[]" value="English" id="eng">
                <label for="eng">English</label><br>

                <input type="checkbox" name="language[]" value="Mandarin" id="man">
                <label for="man">Mandarin</label><br>

                <label>Bio:</label><br>
                <textarea name="bio" rows="4" placeholder="Ceritakan tentang diri Anda..."></textarea>

                <button type="submit">Daftar</button>

            </form>
          @endsection