    <label>Title<input name="title" required value="{{ old('title', $offer->title) }}"></label>
    <label>Description<textarea name="description" rows="3">{{ old('description', $offer->description) }}</textarea></label>
    <label>Occasion<input name="occasion" placeholder="Festival, birthday, anniversary" value="{{ old('occasion', $offer->occasion) }}"></label>
    <label>Discount type<select name="discount_type"><option value="">No discount amount</option><option value="percent" @selected(old('discount_type', $offer->discount_type) === 'percent')>Percent</option><option value="fixed" @selected(old('discount_type', $offer->discount_type) === 'fixed')>Fixed amount</option><option value="making-charge" @selected(old('discount_type', $offer->discount_type) === 'making-charge')>Making-charge benefit</option></select></label>
    <label>Discount value<input name="discount_value" type="number" min="0" step="0.01" value="{{ old('discount_value', $offer->discount_value) }}"></label>
    <label>Starts<input name="starts_at" type="date" value="{{ old('starts_at', $offer->starts_at?->toDateString()) }}"></label>
    <label>Ends<input name="ends_at" type="date" value="{{ old('ends_at', $offer->ends_at?->toDateString()) }}"></label>
    <input type="hidden" name="is_active" value="0">
    <label class="check-label"><input type="checkbox" value="1" name="is_active" @checked(old('is_active', $offer->exists ? $offer->is_active : true))> Publish now</label>
