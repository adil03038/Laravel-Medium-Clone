@props(['user'])

<div {{$attributes}} x-data="{
    following: {{ $user->isFollowedBy(Auth::user()) ? 'true' : 'false' }},
    followersCount: {{ $user->followers()->count() }},
    follow() {
        axios.post('{{ route('follow', $user->id) }}').then(res => {
            this.following = !this.following
            this.followersCount = res.data.followersCount
        }).catch(err => {
            console.log(err)
        })
    }
}" class="w-[320px] border-l px-8">
    {{$slot}}
</div>
