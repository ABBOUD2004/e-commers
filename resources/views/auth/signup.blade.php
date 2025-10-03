@extends('layouts.app')

@section('content')
<div x-data="signupFlow()" class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 dark:from-gray-900 dark:via-slate-900 dark:to-blue-900 flex items-center justify-center p-4 relative overflow-hidden">

    <!-- Header -->
    <div class="absolute top-8 left-1/2 -translate-x-1/2 text-center z-10">
        <div class="flex items-center justify-center space-x-4 mb-3">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg">
                <svg class="h-7 w-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 3h18v18H3z"/></svg>
            </div>
            <h1 class="text-4xl text-gray-800 dark:text-white">ShopVibe</h1>
        </div>
        <p class="text-lg text-gray-600 dark:text-gray-300">Discover. Shop. Love.</p>
    </div>

    <!-- Main Card -->
    <div class="w-full max-w-2xl space-y-8 relative z-10 mt-24">
        <!-- Progress -->
        <div class="space-y-3">
            <div class="flex justify-between text-sm text-muted-foreground">
                <span>Step <span x-text="currentStep"></span> of 3</span>
                <span><span x-text="Math.round((currentStep/3)*100)"></span>% complete</span>
            </div>
            <div class="w-full bg-white/50 dark:bg-gray-800/50 h-3 rounded-full overflow-hidden">
                <div class="bg-blue-600 h-3" :style="'width: ' + (currentStep/3*100) + '%'"></div>
            </div>
        </div>

        <!-- Card -->
        <div class="bg-white/90 dark:bg-gray-900/90 backdrop-blur-md shadow-2xl rounded-xl">
            <div class="text-center p-8">
                <h2 class="text-2xl font-semibold mb-2" x-text="stepTitle()"></h2>
                <p class="text-gray-500 dark:text-gray-300" x-text="stepDescription()"></p>
            </div>

            <div class="px-8 pb-8 space-y-6">
                <!-- Step 1 -->
                <div x-show="currentStep===1" class="space-y-4" x-transition>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="block text-sm font-medium">First Name</label>
                            <input type="text" class="input-field" x-model="form.firstName" placeholder="Emma">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-medium">Last Name</label>
                            <input type="text" class="input-field" x-model="form.lastName" placeholder="Johnson">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-medium">Email</label>
                        <input type="email" class="input-field" x-model="form.email" placeholder="emma@example.com">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="block text-sm font-medium">Birth Month</label>
                            <select class="input-field" x-model="form.birthMonth">
                                <option value="">Month</option>
                                <template x-for="m in 12">
                                    <option :value="m" x-text="new Date(0, m-1).toLocaleString('default', {month:'long'})"></option>
                                </template>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-medium">Birth Year</label>
                            <select class="input-field" x-model="form.birthYear">
                                <option value="">Year</option>
                                <template x-for="y in years">
                                    <option :value="y" x-text="y"></option>
                                </template>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Step 2 -->
                <div x-show="currentStep===2" class="space-y-4" x-transition>
                    <div class="space-y-2">
                        <label>Password</label>
                        <div class="relative">
                            <input :type="showPassword?'text':'password'" class="input-field pr-12" x-model="form.password" placeholder="Create a strong password">
                            <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2" @click="showPassword=!showPassword" x-text="showPassword?'Hide':'Show'"></button>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label>Confirm Password</label>
                        <div class="relative">
                            <input :type="showConfirm?'text':'password'" class="input-field pr-12" x-model="form.confirmPassword" placeholder="Confirm password">
                            <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2" @click="showConfirm=!showConfirm" x-text="showConfirm?'Hide':'Show'"></button>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label>Gender (Optional)</label>
                        <select class="input-field" x-model="form.gender">
                            <option value="">Select gender</option>
                            <option value="female">Female</option>
                            <option value="male">Male</option>
                            <option value="non-binary">Non-binary</option>
                            <option value="prefer-not-to-say">Prefer not to say</option>
                        </select>
                    </div>
                </div>

                <!-- Step 3 -->
                <div x-show="currentStep===3" class="space-y-4" x-transition>
                    <label class="block text-sm font-medium">Select Interests</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <template x-for="interest in interests" :key="interest.id">
                            <div class="flex items-center space-x-3 p-4 rounded-xl border cursor-pointer"
                                 :class="selectedInterests.includes(interest.id)?'border-blue-500 bg-blue-50':'border-gray-200'"
                                 @click="toggleInterest(interest.id)">
                                <input type="checkbox" class="w-5 h-5" x-model="selectedInterests" :value="interest.id">
                                <span x-text="interest.icon" class="text-xl"></span>
                                <span x-text="interest.label" class="flex-1 text-sm"></span>
                            </div>
                        </template>
                    </div>

                    <div class="flex items-center space-x-3 p-5 bg-green-50 border border-green-200 rounded-xl mt-4">
                        <input type="checkbox" x-model="form.notifications" class="w-5 h-5">
                        <label class="text-sm flex items-center cursor-pointer">
                            Send me exclusive deals and personalized offers
                        </label>
                    </div>
                </div>

                <!-- Navigation -->
                <div class="flex justify-between pt-6">
                    <button @click="prevStep()" class="btn-outline" :disabled="currentStep===1">Back</button>
                    <button @click="nextStep()" class="btn-primary" x-text="currentStep===3?'Start Shopping':'Continue'"></button>
                </div>
            </div>
        </div>
    </div>

</div>

<script src="//unpkg.com/alpinejs" defer></script>
<script>
function signupFlow() {
    return {
        currentStep: 1,
        showPassword: false,
        showConfirm: false,
        form: {
            firstName:'', lastName:'', email:'', password:'', confirmPassword:'', birthMonth:'', birthYear:'', gender:'', notifications:true
        },
        interests: [
            {id:'fashion', label:'Fashion & Style', icon:'👗'},
            {id:'electronics', label:'Electronics', icon:'📱'},
            {id:'home', label:'Home & Garden', icon:'🏡'},
            {id:'beauty', label:'Beauty & Personal Care', icon:'💄'},
            {id:'sports', label:'Sports & Outdoors', icon:'⚽'},
            {id:'books', label:'Books & Media', icon:'📚'},
            {id:'toys', label:'Toys & Games', icon:'🧸'},
            {id:'food', label:'Food & Beverages', icon:'🍕'}
        ],
        selectedInterests: [],
        years: Array.from({length:80},(_,i)=>2024-i),

        stepTitle() {
            return this.currentStep===1?'Create your account':this.currentStep===2?'Secure your account':'Tell us about your interests';
        },
        stepDescription() {
            return this.currentStep===1?"Let's start with some basic information about you":this.currentStep===2?"Choose a strong password and help us personalize your experience":"Help us curate the perfect shopping experience for you";
        },
        nextStep() {
            if(this.currentStep<3)this.currentStep++;
        },
        prevStep() {
            if(this.currentStep>1)this.currentStep--;
        },
        toggleInterest(id) {
            if(this.selectedInterests.includes(id)){
                this.selectedInterests = this.selectedInterests.filter(i=>i!==id);
            } else {
                this.selectedInterests.push(id);
            }
        }
    }
}
</script>

<style>
.input-field { width: 100%; padding:0.5rem 0.75rem; border:1px solid #ccc; border-radius:0.5rem; }
.btn-outline { @apply bg-white border border-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-50; }
.btn-primary { @apply bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700; }
</style>
@endsection
