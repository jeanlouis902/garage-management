<div>
    <label for="nom">Nom :</label><br>
    <input type="text" name="nom" id="nom" value="{{ old('nom', $technicien->nom ?? '') }}" required>
    @error('nom')<div style="color:red">{{ $message }}</div>@enderror
</div>

<div style="margin-top:8px">
    <label for="prenom">Prenom :</label><br>
    <input type="text" name="prenom" id="prenom" value="{{ old('prenom', ($technicien->prenom) ?? '') }}">
    @error('prenom')<div style="color:red">{{ $message }}</div>@enderror
</div>

<div style="margin-top:8px">
    <label for="specialite"></label>
    <select class="form-select" name="specialite" id="specialite" aria-label="Default select example">
            <option selected>--</option>
            <option value="Technicien mécanicien automobile">Technicien mécanicien automobile</option>
            <option value="Technicien polyvalent" {{ old('specialite', $technicien->specialite ?? '') == 'Technicien polyvalent' ? 'selected' : '' }}>Technicien polyvalent</option>
            <option value="Technicien en carrosserie" {{ old('specialite', $technicien->specialite ?? '') == 'Technicien en carrosserie' ? 'selected' : '' }}>Technicien en carrosserie</option>
            <option value="Technicien en électricité" {{ old('specialite', $technicien->specialite ?? '') == 'Technicien en électricité' ? 'selected' : '' }}>Technicien en électricité</option>
            <option value="Technicien en pneumatique" {{ old('specialite', $technicien->specialite ?? '') == 'Technicien en pneumatique' ? 'selected' : '' }}>Technicien en pneumatique</option>
        </select>
    @error('specialite')<div style="color:red">{{ $message }}</div>@enderror
</div>

<div style="margin-top:12px">
    <button type="submit">{{ $buttonText ?? 'Save' }}</button>
</div>

{{-- <input type="checkbox" name="specialite" id="specialite" value="{{ old('specialite', ($technicien->specialite) ?? '') }}"> --}}
