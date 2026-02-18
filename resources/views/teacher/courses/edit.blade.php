@extends('layouts.teacher')

@section('title', 'Edit Course - Teacher Portal')

@section('content')
<!-- Top Header -->
<div class="top-header">
    <div class="page-title">
        <h2>Edit Course: {{ $course->course_code }}</h2>
        <p class="date-display">{{ now()->format('l, F j, Y') }}</p>
    </div>
</div>

<!-- Edit Course Form -->
<div style="background: white; border: 1px solid #FFE4F0; border-radius: 16px; padding: 30px; max-width: 800px; margin: 0 auto;">
    <form action="{{ route('teacher.courses.update', $course) }}" method="POST">
        @csrf
        @method('PUT')
        
        <!-- Program Type -->
        <div style="margin-bottom: 20px;">
            <label for="program_type" style="display: block; margin-bottom: 8px; color: #333; font-weight: 500;">Program <span style="color: #FF1493;">*</span></label>
            <select id="program_type" name="program_type" class="form-control" required onchange="updateSpecializations()">
                <option value="">Select Program</option>
                <option value="nursing" {{ $course->program_type == 'nursing' ? 'selected' : '' }}>Bachelor of Science in Nursing</option>
                <option value="midwifery" {{ $course->program_type == 'midwifery' ? 'selected' : '' }}>Bachelor of Science in Midwifery</option>
                <option value="business_admin" {{ $course->program_type == 'business_admin' ? 'selected' : '' }}>BS in Business Administration</option>
                <option value="elementary_ed" {{ $course->program_type == 'elementary_ed' ? 'selected' : '' }}>Bachelor of Elementary Education</option>
                <option value="secondary_ed" {{ $course->program_type == 'secondary_ed' ? 'selected' : '' }}>Bachelor of Secondary Education</option>
                <option value="technology_livelihood" {{ $course->program_type == 'technology_livelihood' ? 'selected' : '' }}>Bachelor of Technology and Livelihood Education</option>
            </select>
            @error('program_type')
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Specialization (Hidden by default, shown only for programs that need it) -->
        <div id="specialization_container" style="margin-bottom: 20px; display: none;">
            <label for="specialization" style="display: block; margin-bottom: 8px; color: #333; font-weight: 500;">Specialization/Major <span style="color: #FF1493;">*</span></label>
            <select id="specialization" name="specialization" class="form-control">
                <option value="">Select Specialization</option>
            </select>
            @error('specialization')
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Hidden field for programs without specialization -->
        <input type="hidden" id="specialization_hidden" name="specialization_hidden" value="N/A">

        <!-- Year Level -->
        <div style="margin-bottom: 20px;">
            <label for="year_level" style="display: block; margin-bottom: 8px; color: #333; font-weight: 500;">Year Level <span style="color: #FF1493;">*</span></label>
            <select id="year_level" name="year_level" class="form-control" required>
                <option value="">Select Year Level</option>
                <option value="1" {{ $course->year_level == 1 ? 'selected' : '' }}>1st Year</option>
                <option value="2" {{ $course->year_level == 2 ? 'selected' : '' }}>2nd Year</option>
                <option value="3" {{ $course->year_level == 3 ? 'selected' : '' }}>3rd Year</option>
                <option value="4" {{ $course->year_level == 4 ? 'selected' : '' }}>4th Year</option>
            </select>
            @error('year_level')
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Semester -->
        <div style="margin-bottom: 20px;">
            <label for="semester" style="display: block; margin-bottom: 8px; color: #333; font-weight: 500;">Semester <span style="color: #FF1493;">*</span></label>
            <select id="semester" name="semester" class="form-control" required>
                <option value="">Select Semester</option>
                <option value="1st" {{ $course->semester == '1st' ? 'selected' : '' }}>1st Semester</option>
                <option value="2nd" {{ $course->semester == '2nd' ? 'selected' : '' }}>2nd Semester</option>
                <option value="summer" {{ $course->semester == 'summer' ? 'selected' : '' }}>Summer</option>
            </select>
            @error('semester')
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Course Code -->
        <div style="margin-bottom: 20px;">
            <label for="course_code" style="display: block; margin-bottom: 8px; color: #333; font-weight: 500;">Course Code <span style="color: #FF1493;">*</span></label>
            <input type="text" 
                   id="course_code" 
                   name="course_code" 
                   value="{{ old('course_code', $course->course_code) }}" 
                   required
                   style="width: 100%; padding: 12px 15px; border: 2px solid #FFE4F0; border-radius: 8px; font-size: 14px;">
            @error('course_code')
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Course Name -->
        <div style="margin-bottom: 20px;">
            <label for="course_name" style="display: block; margin-bottom: 8px; color: #333; font-weight: 500;">Course Name <span style="color: #FF1493;">*</span></label>
            <input type="text" 
                   id="course_name" 
                   name="course_name" 
                   value="{{ old('course_name', $course->course_name) }}" 
                   required
                   style="width: 100%; padding: 12px 15px; border: 2px solid #FFE4F0; border-radius: 8px; font-size: 14px;">
            @error('course_name')
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Capacity -->
        <div style="margin-bottom: 20px;">
            <label for="capacity" style="display: block; margin-bottom: 8px; color: #333; font-weight: 500;">Capacity <span style="color: #FF1493;">*</span></label>
            <input type="number" 
                   id="capacity" 
                   name="capacity" 
                   value="{{ old('capacity', $course->capacity) }}" 
                   min="{{ $course->students->count() }}" 
                   max="100" 
                   required
                   style="width: 100%; padding: 12px 15px; border: 2px solid #FFE4F0; border-radius: 8px; font-size: 14px;">
            <small style="color: #666; display: block; margin-top: 5px;">Minimum capacity: {{ $course->students->count() }} (currently enrolled students)</small>
            @error('capacity')
                <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Description -->
        <div style="margin-bottom: 30px;">
            <label for="description" style="display: block; margin-bottom: 8px; color: #333; font-weight: 500;">Description</label>
            <textarea id="description" 
                      name="description" 
                      rows="4"
                      style="width: 100%; padding: 12px 15px; border: 2px solid #FFE4F0; border-radius: 8px; font-size: 14px;">{{ old('description', $course->description) }}</textarea>
        </div>

        <!-- Form Actions -->
        <div style="display: flex; gap: 15px; justify-content: flex-end;">
            <a href="{{ route('teacher.courses.index') }}" 
               style="padding: 12px 30px; background: white; border: 2px solid #FFE4F0; border-radius: 8px; color: #666; text-decoration: none; font-weight: 500;">
                Cancel
            </a>
            <button type="submit" 
                    style="padding: 12px 30px; background: linear-gradient(135deg, #FF69B4, #FF1493); border: none; border-radius: 8px; color: white; font-weight: 600; cursor: pointer;">
                Update Course
            </button>
        </div>
    </form>
</div>

<script>
const programs = {
    'nursing': {
        name: 'Bachelor of Science in Nursing',
        requiresSpecialization: false,
        specializations: []
    },
    'midwifery': {
        name: 'Bachelor of Science in Midwifery',
        requiresSpecialization: false,
        specializations: []
    },
    'business_admin': {
        name: 'BS in Business Administration',
        requiresSpecialization: true,
        specializations: [
            'Financial Management',
            'Marketing Management',
            'Human Resource Management',
            'Operations Management'
        ]
    },
    'elementary_ed': {
        name: 'Bachelor of Elementary Education',
        requiresSpecialization: true,
        specializations: [
            'Generalist',
            'Special Education',
            'Early Childhood Education'
        ]
    },
    'secondary_ed': {
        name: 'Bachelor of Secondary Education',
        requiresSpecialization: true,
        specializations: [
            'Science - Biology',
            'Science - Chemistry',
            'Science - Physics',
            'Social Studies',
            'Mathematics',
            'English',
            'Filipino'
        ]
    },
    'technology_livelihood': {
        name: 'Bachelor of Technology and Livelihood Education',
        requiresSpecialization: true,
        specializations: [
            'Home Economics',
            'Industrial Arts',
            'Information and Communication Technology',
            'Agri-Fishery Arts'
        ]
    }
};

function updateSpecializations() {
    const programType = document.getElementById('program_type').value;
    const specContainer = document.getElementById('specialization_container');
    const specSelect = document.getElementById('specialization');
    const specHidden = document.getElementById('specialization_hidden');
    const currentSpec = "{{ $course->specialization }}";
    
    if (programType && programs[programType]) {
        const program = programs[programType];
        
        if (program.requiresSpecialization) {
            // Show specialization dropdown
            specContainer.style.display = 'block';
            specSelect.required = true;
            specHidden.disabled = true;
            specHidden.value = '';
            
            // Populate specializations
            specSelect.innerHTML = '<option value="">Select Specialization</option>';
            program.specializations.forEach(spec => {
                const option = document.createElement('option');
                option.value = spec;
                option.textContent = spec;
                if (spec === currentSpec) {
                    option.selected = true;
                }
                specSelect.appendChild(option);
            });
        } else {
            // Hide specialization dropdown, use hidden field
            specContainer.style.display = 'none';
            specSelect.required = false;
            specHidden.disabled = false;
            specHidden.value = 'N/A';
        }
    } else {
        specContainer.style.display = 'none';
        specSelect.required = false;
        specHidden.disabled = false;
        specHidden.value = 'N/A';
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateSpecializations();
});
</script>

<style>
    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #FFE4F0;
        border-radius: 8px;
        font-size: 14px;
        background: white;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #FF1493;
    }
</style>
@endsection