<div class="mb-3">
    {!! html()->label('Name:')->class('form-label') !!}
    {!! html()->text('name')->class('form-control') !!}
    {!! $errors->first('name', '<label class="text-danger mt-2">:message</label>') !!}
</div>
<div class="mb-3">
    {!! html()->label("Father Name:")->class('form-label') !!}
    {!! html()->text('father_name')->class('form-control') !!}
    {!! $errors->first('father_name', '<label class="text-danger mt-2">:message</label>') !!}
</div>
<div class="mb-3">
    {!! html()->label("Email:")->class('form-label') !!}
    {!! html()->email('email')->class('form-control') !!}
    {!! $errors->first('email', '<label class="text-danger mt-2">:message</label>') !!}
</div>

<div class="mb-3">
    {!! html()->label("Hobbies:")->class('form-label') !!}
    {!! html()->select('hobby_ids[]', $hobbies->pluck('name', 'id'), $student->hobby_ids ?? null)->class('form-select')->multiple() !!}
    {!! $errors->first('hobby_ids', '<label class="text-danger mt-2">:message</label>') !!}
</div>