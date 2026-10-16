<template>
	<Stepper
		v-slot="{ isNextDisabled, isPrevDisabled, nextStep, prevStep }"
		v-model="current"
		@update:model-value="(v) => emit('current_step_updated', v)"
		class="block w-full">
		<div class="p-6 flex w-full items-start gap-2">
			<StepperItem
				v-for="(step, i) in steps"
				:key="i"
				v-slot="{ state }"
				class="relative flex w-full flex-col items-center justify-center"
				:step="i">
				<StepperSeparator
					v-if="steps.length - 1 !== i"
					class="absolute left-[calc(50%+20px)] right-[calc(-50%+10px)] top-5 block h-0.5 shrink-0 rounded-full bg-muted group-data-[state=completed]:bg-primary" />

				<StepperTrigger as-child>
					<Button
						:variant="
							state === 'completed' || state === 'active' ? 'default' : 'outline'
						"
						size="icon"
						class="z-10 rounded-full shrink-0"
						:class="[
							state === 'active' &&
								'ring-2 ring-ring ring-offset-2 ring-offset-background',
						]"
						:disabled="flag < i">
						<Check v-if="state === 'completed'" class="size-5" />
						<component v-else :is="step.icon" class="w-4 h-4" />
					</Button>
				</StepperTrigger>

				<div class="mt-5 flex flex-col items-center text-center">
					<StepperTitle
						:class="[state === 'active' && 'text-primary']"
						class="text-sm font-semibold transition lg:text-base">
						{{ step.title }}
					</StepperTitle>
					<StepperDescription
						:class="[state === 'active' && 'text-primary']"
						class="sr-only text-xs text-muted-foreground transition md:not-sr-only lg:text-sm">
						{{ step.description }}
					</StepperDescription>
				</div>
			</StepperItem>
		</div>
	</Stepper>
</template>

<script setup lang="ts">
import {
	Stepper,
	StepperDescription,
	StepperItem,
	StepperSeparator,
	StepperTitle,
	StepperTrigger,
} from '@/ts/components/ui/stepper';
import { Check } from 'lucide-vue-next';
import { Button } from '../ui/button';
import { ref, toRef, watch } from 'vue';

interface Props {
	current_step: number;
	flag: number;
	steps: any[];
}

interface Emits {
	(e: 'current_step_updated', v: any): void;
}

const { current_step, flag, steps }: Props = defineProps<Props>();

const current = ref(current_step);

const emit: Emits = defineEmits<Emits>();

watch(
	() => current_step,
	(v) => (current.value = v)
);
</script>
