<x-input name="name" label="Nama Penyelenggara" :value="$organizer->name ?? ''" placeholder="contoh: Perkumpulan Kicau Mania Banjarbaru" required />
<x-input name="city" label="Kota" :value="$organizer->city ?? ''" placeholder="contoh: Banjarbaru" required />
<x-input type="tel" name="phone" label="Telepon" :value="$organizer->phone ?? ''" placeholder="contoh: 0812 3456 7890" />
<x-input type="email" name="email" label="Email" :value="$organizer->email ?? ''" placeholder="contoh: panitia@example.com" />
