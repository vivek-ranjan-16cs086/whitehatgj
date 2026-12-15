    <label>Plan name<input name="name" required value="{{ old('name', $scheme->name) }}"></label>
    <label>Summary<textarea name="summary" rows="2">{{ old('summary', $scheme->summary) }}</textarea></label>
    <label>Duration in months<input name="duration_months" type="number" min="1" max="60" required value="{{ old('duration_months', $scheme->duration_months) }}"></label>
    <label>Monthly amount (leave blank for customer choice)<input name="monthly_amount" type="number" min="1" step="0.01" value="{{ old('monthly_amount', $scheme->monthly_amount) }}"></label>
    <label>Monthly due day<input name="due_day" type="number" min="1" max="28" required value="{{ old('due_day', $scheme->due_day ?? 5) }}"></label>
    <label>Benefit description<textarea name="company_benefit" rows="2">{{ old('company_benefit', $scheme->company_benefit) }}</textarea></label>
    <label>Terms<textarea name="terms" rows="3">{{ old('terms', $scheme->terms) }}</textarea></label>
    <input type="hidden" name="is_active" value="0">
    <label class="check-label"><input type="checkbox" value="1" name="is_active" @checked(old('is_active', $scheme->exists ? $scheme->is_active : true))> Available to customers</label>
