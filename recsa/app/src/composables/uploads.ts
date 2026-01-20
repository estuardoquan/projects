import { reactive, type Reactive } from 'vue';

type FileObjectFit = 'object-contain' | 'object-cover';

interface FileObjectPosition {
	x: number;
	y: number;
}

interface SelectedFile {
	file: File;
	url: string;
	object_fit: FileObjectFit;
	object_position: FileObjectPosition;
	style?: any;
}

const selected_files: Reactive<SelectedFile[]> = reactive([]);

export type { FileObjectFit, FileObjectPosition, SelectedFile };

export { selected_files };
