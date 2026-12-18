<label for="name">Название</label>
<input id="name" name="name" value="{{ old('name', $article->name ?? '') }}" maxlength="255" required>
@error('name') <p class="error">{{ $message }}</p> @enderror

<label for="date">Дата публикации</label>
<input type="date" id="date" name="date" value="{{ old('date', isset($article) ? $article->date->format('Y-m-d') : date('Y-m-d')) }}" required>
@error('date') <p class="error">{{ $message }}</p> @enderror

<label for="preview_image">Превью</label>
<select id="preview_image" name="preview_image">
    @foreach (['preview.webp', 'preview_2.webp'] as $image)
        <option value="{{ $image }}" @selected(old('preview_image', $article->preview_image ?? '') === $image)>{{ $image }}</option>
    @endforeach
</select>
@error('preview_image') <p class="error">{{ $message }}</p> @enderror

<label for="full_image">Полное изображение</label>
<select id="full_image" name="full_image">
    @foreach (['full.webp', 'full_2.jpeg'] as $image)
        <option value="{{ $image }}" @selected(old('full_image', $article->full_image ?? '') === $image)>{{ $image }}</option>
    @endforeach
</select>
@error('full_image') <p class="error">{{ $message }}</p> @enderror

<label for="shortDesc">Краткое описание</label>
<textarea id="shortDesc" name="shortDesc" rows="3" maxlength="500" required>{{ old('shortDesc', $article->shortDesc ?? '') }}</textarea>
@error('shortDesc') <p class="error">{{ $message }}</p> @enderror

<label for="desc">Полный текст</label>
<textarea id="desc" name="desc" rows="7" maxlength="20000" required>{{ old('desc', $article->desc ?? '') }}</textarea>
@error('desc') <p class="error">{{ $message }}</p> @enderror
